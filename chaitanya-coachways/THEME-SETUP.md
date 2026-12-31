# Chaitanya Coachways — WordPress theme

The approved static build converted into a standalone, Elementor-friendly WordPress theme.

It is **not** a Hello Elementor child theme. It stands on its own, so the site works with free
Elementor, with Elementor Pro, or with no Elementor at all — and it hands each template over to
Elementor Pro's Theme Builder the moment a template exists for that location.

---

## 1. Install — upload and go

1. **Appearance → Themes → Add New → Upload Theme** → `chaitanya-coachways.zip` → **Activate**.

That is the whole installation. Activation builds the site:

- all 14 pages created and published
- all five menus built and assigned to their locations
- Home set as the static front page
- pretty permalinks switched on (`/about/`, not `/?page_id=12`)
- the Elementor kit seeded with the brand colours, fonts and breakpoints

Open the site and it is the approved build, complete. Nothing else is required —
no page building, no menu assignment, no Reading settings.

Elementor does not need to be installed for the site to work. If it *is* installed at
activation time, the kit seeding runs too; if you add Elementor later, see §6.

### Where the page content comes from

Each page is created **empty** and renders the design shipped in `content/<slug>.php`,
generated from the approved static build. The moment anyone edits a page — in Elementor
or the block editor — their version replaces the shipped design **for that page only**.
Every other page is untouched.

This is what makes it upload-and-go without trapping the content: nothing is locked in
the database, and nothing has to be imported.

Installation runs once and marks itself done, so it never re-runs or overwrites later
work. If you delete something by accident, **Appearance → Chaitanya Setup** recreates
only what is missing.

---

## 2. What activation configures

| Elementor Global | Value | Token |
|---|---|---|
| Primary | `#1D4938` | `--cc-green` |
| Secondary | `#F2A007` | `--cc-amber` |
| Text | `#1A1A16` | `--cc-ink` |
| Accent | `#F0E6D3` | `--cc-sand` |
| Custom — Cream | `#F9F4E9` | `--cc-cream` |
| Custom — Muted | `#6E675A` | `--cc-muted` |

| Global Font | Family | Weight |
|---|---|---|
| Primary | hobo-std | 400 |
| Secondary | Figtree | 400 |
| Text | Figtree | 400 |
| Accent | Figtree | 600 |

Plus Content Width **1300**, tablet breakpoint **1024**, mobile **767** — matching the build exactly.

It seeds **once**. An already-configured kit is never overwritten.

---

## 3. How the templates and Elementor interact

Every template checks for an Elementor Pro Theme Builder template first and stands down if one is
published:

| View | Theme file | Elementor location |
|---|---|---|
| Header | `header.php` | `header` |
| Footer | `footer.php` | `footer` |
| Single post | `single.php` | `single` |
| Blog / archive / search | `index.php` | `archive` |
| Page | `page.php` | — |
| 404 | `404.php` | `single` |

**Pages built in Elementor render edge to edge.** `page.php` detects an Elementor-built page and
outputs `the_content()` alone — no theme hero, no wrapper — so the Elementor design is exactly what
ships. A page written in the block editor instead gets the `.cc-phero` hero (its featured image
becomes the photographic variant, its excerpt becomes the lead) plus a `.cc-prose` content well.

This is why you can design all 15 pages in Elementor without fighting the theme.

---

## 4. Where the content lives now

| Was hard-coded in the static build | Now |
|---|---|
| Phone, email, street, city, hours | **Customize → Business details** (was 69 copies of the email) |
| Social links (`href="#"`) | **Customize → Social links** — empty hides the icon rather than shipping a dead link |
| Footer headline, blurb, credit | **Customize → Footer** |
| Header CTA text and target | **Customize → Header** |
| Slogan and browser title ("Every Town & Village") | **Customize → Header → Slogan** — also ends every page's browser title |
| Homepage title lettering (sunset inside the letters, or plain orange-yellow) | **Customize → Header → Homepage title — lettering** |
| Pickup cities (Western Canada + Seattle) | `cc_pickup_cities()` in `inc/template-tags.php` — feeds all three pickup dropdowns |
| Festival calendar | `inc/festivals.php` — add each date under `events`; past dates disappear by themselves. The contact form's event dropdown and its automatic travel date use the same list |
| Nav items | **Appearance → Menus** (5 locations) |
| `LocalBusiness` JSON-LD | Built from the Customizer values in `inc/schema.php` |

### The rating is off by default — deliberately

The static build hard-coded `"ratingValue":"4.9"` / `"ratingCount":"128"` into the structured data.
Publishing an aggregateRating that cannot be corroborated from a public review profile is a
review-snippet violation and can draw a Google manual action. The fields now sit empty under
**Customize → Business details → Rating** and the schema omits the block entirely until they are
filled in. Fill them only once the figures are verifiable.

If Rank Math, Yoast or SEOPress is active, the theme suppresses its own schema automatically so the
page never ships two competing graphs.

---

## 5. Animations

`assets/js/main.js` ships unchanged and still drives everything: scroll reveals, the media wipe,
count-ups, the sticky/hiding header, the marquee, the drawer, the lightbox, reading progress and
back-to-top.

To animate an Elementor widget, set the attributes under **Advanced → Attributes**:

```
data-anim|fade-up
data-delay|150
```

Parent container for an auto-stagger: `data-stagger|120`.

Use **either** these attributes **or** Elementor's own Motion Effects on a given element — never
both on the same one.

> Do not reimplement the media wipe with `clip-path` on the animated element. A fully clipped
> element reports zero intersection area, so neither the IntersectionObserver nor native lazy
> loading ever fires and the image never appears. The build uses a sliding curtain for this reason.

---

## 6. The stylesheet

`assets/css/style.css` is the single source of truth and is shared, unchanged, with the static
build. Change a token at the top of that file and it propagates everywhere.

The theme's own root `style.css` holds only the WordPress theme header plus a **markup bridge** —
rules that map WordPress's output onto the design's class contract (`the_posts_pagination()` wraps
links in `.nav-links`; `wp_nav_menu()` needs the footer middot restored; Gutenberg blocks inside
`.cc-prose`; comments; search form). Keep brand changes in the tokens, not here.

When building sections in Elementor, set the Container's **Advanced → CSS Classes** to the matching
class (`cc-section cc-section--sand`, `cc-statband`, `cc-vcard`, …) and leave its padding and
background at default — otherwise Elementor's inline styles fight the tokens.

`ELEMENTOR-NOTES.md` in the parent folder carries the full section-to-widget mapping table.

---

## 7. Still outstanding (carried over from the static build)

These are client decisions the conversion does not resolve:

- [ ] **Forms** — `main.js` only validates and shows a confirmation; it sends nothing. Replace with
      Elementor Forms (Email + autoresponder + reCAPTCHA/Honeypot) or Contact Form 7 before launch.
      This is the one item that actively misleads visitors if shipped as-is.
- [ ] **Pricing** — every figure is illustrative.
- [ ] **Terms & Privacy** — drafts, need legal review against PIPEDA and Alberta PIPA.
- [ ] **Email address** — a branded address would read better than the Gmail one; it is now a single
      Customizer field.
- [ ] **Photography** — the mockup photos are replaced. The coach images (`prevost-*.jpg`,
      `interior-blue-seats.jpg`) are renders rather than photos of the actual fleet, and the five
      festival photos (`fest-*.jpg`) and five destination photos (`dest-*.jpg`) appear to be
      third-party photographs. Confirm the licence for each before launch. To swap one later, drop a file with the same name into `assets/img/`.
- [ ] **Emerald Lake** — the client's list said "Marine Lake". The photo supplied shows Emerald Lake
      (Yoho), so it is labelled that way. If Maligne Lake (Jasper) was meant, it needs its own photo.
- [ ] **Kirtan photo** — `fest-kirtan-group.jpg` is a close crop of `prevost-festival-temple.jpg`, enlarged from
      576 to 1152 pixels wide. Replace it with a full-size photo when one is available.
- [ ] **"You Are the Captain" card** (Travelling Together) — written from the client's own notes. Needs the
      client's approval.
- [ ] **Annual Spiritual Tours photos** — the main photo and its close-up are one picture of one
      festival. Replace both together if a photo set of a single event is supplied.
- [ ] **Festival dates** — 2027 dates come from the organisers' own pages (checked December 2026).
      San Francisco Rathayatra and the kirtan festivals had none published yet. Coach departure
      times and prices still need to come from the client.
- [ ] **Interactive guide & meditation tours** (Tours page) — copy written from the client's own
      change list. Needs the client's approval.
- [ ] **Stats** — "4,800+ trips", "4.9/5 from 128 reviews" need confirming.
- [ ] **Favicon** — none in the build. Set one under **Customize → Site Identity**.
- [ ] **Canonical / og:url / robots.txt / sitemap.xml** — absent from the static build; an SEO
      plugin (Rank Math or Yoast) now supplies all four. Install one.

---

## 8. Recommended plugins

| Need | Plugin |
|---|---|
| SEO, schema, sitemap, canonicals | Rank Math or Yoast |
| Forms | Elementor Pro Forms, or Contact Form 7 + Flamingo |
| Image optimisation / WebP | ShortPixel or Imagify |
| Caching | WP Rocket or LiteSpeed Cache |
| Backups | UpdraftPlus |
| Security | Wordfence |

**Performance:** convert the five JPEGs to WebP, keep `fetchpriority="high"` on the hero and
`loading="lazy"` below the fold, turn on Elementor → Performance → **Google Fonts: Local** (the
theme drops its own preconnect hints automatically when you do), Optimized DOM Output, and CSS Print
Method: External File.

---

## 9. File map

```
chaitanya-coachways/
├── style.css               theme header + WordPress markup bridge
├── functions.php           bootstrap
├── header.php footer.php   chrome, with Elementor location hand-off
├── index.php               blog / archive / search loop
├── home.php archive.php search.php   delegate to index.php
├── page.php single.php 404.php comments.php searchform.php
├── inc/
│   ├── setup.php           theme supports, menus, widgets, body classes
│   ├── enqueue.php         styles, scripts, resource hints
│   ├── nav-walker.php      flat-anchor walker for .cc-nav / .cc-drawer__nav
│   ├── template-tags.php   heroes, breadcrumbs, cards, business details
│   ├── customizer.php      business details, socials, footer, header CTA
│   ├── elementor.php       locations, kit seeding, canvas background
│   ├── schema.php          LocalBusiness JSON-LD
│   └── starter.php         Appearance → Chaitanya Setup
├── template-parts/
│   ├── content-card.php            .cc-post card
│   ├── travelling-together.php     shared by Home and About
│   ├── annual-spiritual-tours.php  Home
│   └── spiritual-tours.php         festival cards + register banner, Home and Services
├── content/                shipped page designs, one per slug — rendered only
│                           while that page has no content of its own
└── assets/                 css, js, img — shared with the static build
```
