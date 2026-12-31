# Converting this build to WordPress + Elementor

The markup was written with this conversion in mind: every section is a self-contained block that
maps to one Elementor Container, class names are flat (no deep nesting to unpick), and all design
decisions live in CSS variables so they can become Elementor Globals.

---

## 1. Set up the Globals first

**Site Settings → Global Colors** — create these to match `:root` in `style.css`:

| Elementor slot | Hex | Token |
|---|---|---|
| Primary | `#1D4938` | `--cc-green` |
| Secondary | `#F2A007` | `--cc-amber` |
| Text | `#1A1A16` | `--cc-ink` |
| Accent | `#F0E6D3` | `--cc-sand` |
| *custom* Cream | `#F9F4E9` | `--cc-cream` |
| *custom* Muted | `#6E675A` | `--cc-muted` |

**Site Settings → Global Fonts**

| Slot | Font | Use |
|---|---|---|
| Primary | hobo-std (400, Adobe Fonts) | All headings |
| Secondary | Figtree (400) | Body, UI |
| Text | Figtree (400) | Paragraphs |
| Accent | Figtree (600) | Buttons, labels, eyebrows |

Load both from Google Fonts, weights `Playfair Display 400–600 + italic` and `Figtree 300–700`.

**Site Settings → Layout**

- Content Width: **1300**
- Breakpoints: Tablet **1024**, Mobile **767** (matching this build exactly)

---

## 2. Keep the stylesheet

The fastest and most faithful route is to keep `style.css` as-is and let it do the visual work:

1. Child theme → enqueue `style.css` and `main.js` in `functions.php`:

```php
add_action( 'wp_enqueue_scripts', function () {
    wp_enqueue_style(  'cc-theme', get_stylesheet_directory_uri() . '/assets/css/style.css', [], '1.0' );
    wp_enqueue_script( 'cc-theme', get_stylesheet_directory_uri() . '/assets/js/main.js', [], '1.0', true );
} );
```

2. Build each section as an Elementor Container and give it the matching CSS class
   (`cc-section cc-section--sand`, `cc-statband`, `cc-vcard`, and so on) in
   **Advanced → CSS Classes**.
3. Set Container padding/background to "default" and let the stylesheet handle it — otherwise
   Elementor's inline styles will fight the tokens.

The alternative — rebuilding every style in the Elementor UI — works too, but you lose the single
source of truth for colour and spacing.

---

## 3. Section → widget mapping

| Build block | Elementor equivalent |
|---|---|
| Header + nav | **Theme Builder → Header**. Nav Menu widget, class `cc-nav`; logo as Site Logo |
| Logo lotus + slogan | The lotus is inline SVG; a Site Logo image replaces it. The slogan line (`.cc-logo__tag`) is a Text widget under the logo, hidden below 1200px |
| Masthead click-to-call | Icon Box widget, class `cc-header__phone`, linked to `tel:` — place it before the CTA button in the same flex row |
| Mobile drawer | Elementor's Nav Menu mobile dropdown, or keep `.cc-drawer` markup via an HTML widget |
| Hero (`.cc-hero`) | Container with background image + Heading, Text, Button widgets |
| Quick quote bar | **Elementor Forms** widget, class `cc-bookbar`, one step, 4 fields + submit. Sits under the hero photo, not on it |
| Trust marquee | HTML widget (keep `.cc-marquee` markup — `main.js` clones the track for a seamless loop) |
| About split | Two-column Container; Image widget + Heading + Text + Button |
| `.cc-badge` (EST. 1994) | Inner container, absolute position, or an Image Box with custom CSS |
| Service cards | **Loop Grid** over a "Services" CPT, or three Image Box widgets with class `cc-scard` |
| Culture tiles (`.cc-ctile`) | Four-column Container, Icon Box widgets. The lotus watermark is a CSS `::after` — keep the class rather than adding a background image |
| Festival cards (`.cc-fest`) | Three-column Container, one Container per card. The banner is a CSS gradient driven by `--fest-a` / `--fest-b` set inline per card, not an image |
| Stats band | Container `cc-statband` + 4 Counter widgets (Elementor's Counter replaces `data-count`) |
| Value cards | Icon Box widgets, class `cc-vcard` (`cc-vcard--accent` on the second) |
| Testimonials | **Testimonial Carousel**, or three Containers with class `cc-quote` |
| Gallery | **Gallery widget** with its own lightbox — drop `data-lightbox` and the JS lightbox |
| Gallery filters | Gallery widget's built-in category filter |
| FAQ accordion | **Accordion widget** — drop `.cc-acc` and its JS |
| Pricing cards | **Price Table** widget, or Containers with class `cc-plan` |
| Rate tables | HTML widget, or a table plugin; keep the `.cc-table-wrap` scroll container |
| Contact form | **Elementor Forms** (recommended) or Contact Form 7, class `cc-contact__form` |
| Map | Google Maps widget |
| Blog listing | **Posts** or **Loop Grid** widget, class `cc-posts` |
| Blog article | **Theme Builder → Single Post**; keep `.cc-prose` on the content widget |
| Footer | **Theme Builder → Footer**, one template for all pages |
| 404 | **Theme Builder → 404 Page** |

---

## 4. Animations

Two options — pick one, don't mix them on the same element.

**Option A (recommended): keep `main.js`.**
Keep the `data-anim`, `data-delay` and `data-stagger` attributes (set them in
**Advanced → Attributes** on each widget). You get the stagger and the media wipe exactly as built.

**Option B: use Elementor's entrance animations.**
Remove the `data-anim` attributes and set **Advanced → Motion Effects → Entrance Animation** per
widget. Rough mapping:

| This build | Elementor |
|---|---|
| `fade-up` | Fade In Up |
| `fade-right` / `fade-left` | Fade In Left / Fade In Right |
| `zoom-in` | Zoom In |
| `reveal` | No equivalent — use Fade In Up, or keep Option A for these |

Either way, keep the rest of `main.js`: the sticky/hide header, marquee cloning, parallax, lightbox,
reading progress and back-to-top have no Elementor equivalent in the free version.

> **Do not** reimplement the media wipe with `clip-path` on the animated element. A fully clipped
> element reports zero intersection area, so neither the observer nor native lazy-loading fires and
> the image never appears. This build uses a sliding curtain for that reason.

---

## 5. Forms

`main.js` only validates and shows a confirmation — it sends nothing. Replace with Elementor Forms:

- Fields: Name*, Phone*, Email*, Service (select: Charter Bus / Shuttle Bus / Tours / Not sure yet),
  Travel date, Passengers (number), Pickup, Destination, Trip details (textarea)
- Actions After Submit: **Email** (to the company) + **Email 2** (autoresponder) + **Redirect** or
  an inline success message reading *"Thank you — your request is on its way. We reply within one
  business day."*
- Add reCAPTCHA v3 or Honeypot — this form will attract spam
- Apply class `cc-field` to field wrappers so the existing input styling carries over

The hero quick-quote bar should pass its values through to the full contact form, or simply submit
as its own short form — it currently `GET`s to `contact.html`.

---

## 6. Performance checklist

- Convert the five JPEGs to **WebP** and serve responsive sizes (ShortPixel, Imagify, or Elementor's
  built-in image optimiser)
- The hero image is `fetchpriority="high"`; everything below the fold is `loading="lazy"` — preserve
  that when swapping in the Image widget
- Self-host Google Fonts (Elementor → Performance → Google Fonts: Local) to remove the external
  request and keep things tidy under GDPR/PIPEDA
- Enable Elementor's Optimized DOM Output and CSS Print Method: External File
- Leave `style.css` and `main.js` unminified in the repo; let a caching plugin minify on output

---

## 7. Page templates to create

1. **Header** (Theme Builder, all pages)
2. **Footer** (Theme Builder, all pages)
3. **Home** (Elementor Canvas or Full Width)
4. **Inner page** — reusable section pattern: `.cc-phero` hero + breadcrumbs + content
5. **Dark hero variant** — add body class `has-dark-hero` to pages using `.cc-phero--media`
   (Services, Charter, Shuttle, Tours, Blog single) so the logo inverts over the photo
6. **Single Post**
7. **Archive / Blog**
8. **404**

---

## 8. Recommended plugins

| Need | Plugin |
|---|---|
| SEO + schema | Rank Math or Yoast (the homepage already has `LocalBusiness` JSON-LD — don't duplicate it) |
| Forms | Elementor Pro Forms, or Contact Form 7 + Flamingo |
| Image optimisation | ShortPixel / Imagify |
| Caching | WP Rocket or LiteSpeed Cache |
| Backups | UpdraftPlus |
| Security | Wordfence |
