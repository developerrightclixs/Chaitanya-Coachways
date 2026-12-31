// Turns the WordPress theme into plain web pages in site/, which Vercel hosts.
//
//   node tools/export.mjs
//
// It starts a temporary WordPress with the theme, saves every page that can be
// reached from the homepage, copies the theme's files, checks that nothing is
// missing, and stops WordPress again. site/ is only replaced if all of it works.
import { spawn, execFileSync } from 'node:child_process';
import { cpSync, existsSync, mkdirSync, readFileSync, renameSync, rmSync, writeFileSync } from 'node:fs';
import { dirname, join, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';

const ROOT = resolve(dirname(fileURLToPath(import.meta.url)), '..');
const SLUG = 'chaitanya-coachways';
const THEME = join(ROOT, SLUG);
const OUT = join(ROOT, 'site');
const TMP = join(ROOT, '.site-new');
const PORT = 9411;
const ORIGIN = `http://127.0.0.1:${PORT}`;
const THEME_URL = `/wp-content/themes/${SLUG}/`;

const sleep = (ms) => new Promise((r) => setTimeout(r, ms));

function startWordPress() {
  const args = ['-y', '--prefer-offline', '@wp-playground/cli@latest', 'server', `--port=${PORT}`, '--wp=7.2',
    '--blueprint=tools/preview-setup.json', '--mount-dir', `./${SLUG}`, `/wordpress/wp-content/themes/${SLUG}`];
  const child = spawn(['npx', ...args].join(' '), { cwd: ROOT, shell: true, env: { ...process.env, MSYS_NO_PATHCONV: '1' } });
  child.log = '';
  for (const s of [child.stdout, child.stderr]) s.on('data', (d) => { child.log += d; });
  return child;
}

function stopWordPress(child) {
  if (child.exitCode !== null) return;
  if (process.platform === 'win32') {
    try { execFileSync('taskkill', ['/PID', String(child.pid), '/T', '/F'], { stdio: 'ignore' }); } catch {}
  } else child.kill();
}

async function get(path) {
  const r = await fetch(ORIGIN + path, { redirect: 'follow', signal: AbortSignal.timeout(60000) });
  return { status: r.status, html: await r.text() };
}

// Make the page independent of WordPress: site-relative addresses, short asset
// paths, and none of the tags that point at WordPress services.
function clean(html) {
  html = html
    .replace(/<link rel="alternate" type="application\/rss\+xml"[^>]*>\s*/g, '')
    .replace(/<link rel="alternate" title="(?:oEmbed|JSON)[^>]*>\s*/g, '')
    .replace(/<link rel="(?:https:\/\/api\.w\.org\/|EditURI|shortlink|canonical)"[^>]*>\s*/g, '')
    .replace(/<link rel='(?:shortlink|canonical)'[^>]*>\s*/g, '')
    .replace(/<link rel='dns-prefetch' href='\/\/127\.0\.0\.1[^>]*>\s*/g, '')
    .replace(/<meta name="generator"[^>]*>\s*/g, '')
    .replace(/<meta name=['"]robots['"][^>]*>\s*/g, '<meta name="robots" content="noindex, nofollow">\n')
    .replace(/<script type="speculationrules">[\s\S]*?<\/script>\s*/g, '')
    .replace(/<script id="wp-emoji-settings"[\s\S]*?<\/script>\s*<script type="module">[\s\S]*?<\/script>\s*/g, '')
    .replace(/<style id="wp-emoji-styles-inline-css">[\s\S]*?<\/style>\s*/g, '');
  const esc = ORIGIN.replaceAll('/', '\\/');
  return html
    .replaceAll(ORIGIN + THEME_URL + 'assets/', '/assets/')
    .replaceAll(ORIGIN + THEME_URL + 'style.css', '/assets/css/theme.css')
    .replaceAll(esc + THEME_URL.replaceAll('/', '\\/') + 'assets\\/', '\\/assets\\/')
    .replace(new RegExp(ORIGIN.replaceAll('.', '\\.') + '(?=["\'])', 'g'), '/')
    .replaceAll(ORIGIN, '')
    .replaceAll(esc, '');
}

const links = (html) => [...html.matchAll(/\b(?:href|action)=["']([^"']+)["']/g)].map((m) => m[1]);

function save(rel, text) {
  const f = join(TMP, rel);
  mkdirSync(dirname(f), { recursive: true });
  writeFileSync(f, text);
}

const wp = startWordPress();
try {
  let ready = false;
  for (let i = 0; i < 90 && !ready; i++) {
    if (wp.exitCode !== null) throw new Error('WordPress stopped early:\n' + wp.log.slice(-1500));
    ready = /Ready!/.test(wp.log);
    if (!ready) await sleep(1000);
  }
  if (!ready) throw new Error('WordPress did not start:\n' + wp.log.slice(-1500));

  rmSync(TMP, { recursive: true, force: true });
  const pages = new Map();
  let queue = ['/'];
  while (queue.length) {
    const batch = queue.splice(0, 3);
    const got = await Promise.all(batch.map(get));
    got.forEach(({ status, html }, i) => {
      const path = batch[i];
      if (status !== 200) throw new Error(`${path} answered ${status}`);
      if (/<b>(?:Warning|Notice|Deprecated|Fatal error|Parse error)<\/b>/i.test(html)) throw new Error(`${path} shows a PHP error`);
      pages.set(path, clean(html));
    });
    for (const { html } of got) for (const l of links(clean(html))) {
      const p = l.split(/[?#]/)[0];
      if (!p.startsWith('/') || p.startsWith('//') || p.startsWith('/assets/') || p.startsWith('/wp-')) continue;
      if (!pages.has(p) && !queue.includes(p) && !batch.includes(p)) queue.push(p);
    }
  }
  if (pages.size < 10) throw new Error(`Only ${pages.size} pages were found`);

  for (const [p, html] of pages) save(p === '/' ? 'index.html' : `${p.replace(/^\/|\/$/g, '')}/index.html`, html);
  save('404.html', clean((await get('/page-that-does-not-exist/')).html));
  cpSync(join(THEME, 'assets'), join(TMP, 'assets'), { recursive: true });
  save('assets/css/theme.css', readFileSync(join(THEME, 'style.css')));
  save('robots.txt', 'User-agent: *\nDisallow: /\n');

  // Every address used by a page must exist in the export.
  const problems = [];
  for (const [p, html] of [...pages, ['404', readFileSync(join(TMP, '404.html'), 'utf8')]]) {
    if (/127\.0\.0\.1|localhost/.test(html)) problems.push(`${p}: still points at this computer`);
    const used = [...html.matchAll(/\b(?:href|src|action|poster)=["'](\/[^"'\/][^"']*|\/)["']/g)].map((m) => m[1]);
    for (const m of html.matchAll(/\bsrcset=["']([^"']+)["']/g)) used.push(...m[1].split(',').map((s) => s.trim().split(/\s+/)[0]));
    for (const m of html.matchAll(/url\(["']?(\/[^"')]+)/g)) used.push(m[1]);
    for (const u of new Set(used)) {
      if (!u.startsWith('/')) continue;
      const [path, hash] = u.replace(/\?[^#]*/, '').split('#');
      const file = path.endsWith('/') ? join(TMP, path, 'index.html') : join(TMP, path);
      if (!existsSync(file)) problems.push(`${p}: missing ${u}`);
      else if (hash && path.endsWith('/') && !readFileSync(file, 'utf8').includes(`id="${hash}"`)) problems.push(`${p}: no section for ${u}`);
    }
  }
  if (problems.length) throw new Error('The export has problems:\n' + [...new Set(problems)].join('\n'));

  rmSync(OUT, { recursive: true, force: true });
  renameSync(TMP, OUT);
  console.log(`${pages.size} pages exported to site/:\n${[...pages.keys()].sort().join('  ')}`);
} catch (e) {
  console.error(String(e.message || e));
  process.exitCode = 1;
} finally {
  stopWordPress(wp);
}
