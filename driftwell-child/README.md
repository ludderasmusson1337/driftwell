# DriftWell child theme — install & setup guide

A Blocksy-based child theme for WordPress + WooCommerce. Ports the editorial
DriftWell design (charcoal / warm sand / amber, Cormorant Garamond + Montserrat)
into a real, maintainable WordPress theme.

---

## 0. What's in here

```
driftwell-child/
├── style.css                                  ← theme manifest (WP reads this)
├── functions.php                              ← enqueues, Woo support, hooks
├── page-driftwell-home.php                    ← homepage template
├── assets/css/
│   ├── homepage.css                           ← hero, marquee, grid, etc.
│   └── product.css                            ← PDP styles
└── woocommerce/
    ├── archive-product.php                    ← shop grid override
    └── content-single-product.php             ← PDP override
```

---

## 1. Prerequisites (on your WordPress site)

Install and **activate** these in Dashboard → Plugins / Themes:

1. **Blocksy** (theme — the parent)
   Appearance → Themes → Add New → search "Blocksy" → Install → Activate.
2. **WooCommerce** (plugin)
   Plugins → Add New → search "WooCommerce" → Install → Activate.
   Run the setup wizard (country, currency, payment, etc.).
3. *(Optional but recommended)* **Blocksy Companion** — adds header/footer
   builder. Blocksy will prompt you to install it on first activation.

> Tip: If you prefer **Kadence** or **GeneratePress** over Blocksy, swap
> `Template: blocksy` in `style.css` for `Template: kadence` or
> `Template: generatepress` and adjust the two filter hooks in
> `page-driftwell-home.php` that disable the parent header/footer
> (`blocksy:header:enabled` → `kadence_header` / etc.).

---

## 2. Package the theme as a zip

**From your local machine** (where this repo lives):

```bash
cd driftwell-child && zip -r ../driftwell-child.zip . -x ".*" && cd ..
```

You now have `driftwell-child.zip` in the project root. That's what you upload
to WordPress.

---

## 3. Install the theme in WordPress

1. Log into your WP admin.
2. **Appearance → Themes → Add New → Upload Theme**.
3. Choose `driftwell-child.zip` → **Install Now** → **Activate**.

   WP will warn you if Blocksy (the parent) isn't installed — install Blocksy
   first if so.

If your host blocks zip upload (some managed hosts do), you can SFTP the
unzipped `driftwell-child/` folder into `/wp-content/themes/` instead, then
activate it from Appearance → Themes.

---

## 4. Wire up the homepage

1. **Pages → Add New**
2. Title it `Home`.
3. On the right sidebar → **Page Attributes → Template** → pick
   **"DriftWell Home"**.
4. Publish (you can leave the block editor body empty — the template renders
   everything).
5. **Settings → Reading**:
   - *Your homepage displays* → **A static page**
   - *Homepage* → select your new "Home" page

Visit your site — the editorial hero, marquee, and product grid should load.
Product tiles pull the 6 most recent published products from WooCommerce.

---

## 5. Wire up the shop & products

1. **WooCommerce → Settings → Products → General** — confirm the "Shop page"
   is set (defaults to `/shop`).
2. **Products → Add New** — create your 10 products. Each product wants:
   - **Title** (e.g. "Low-Tide Carafe")
   - **Short description** — one-line meta shown under the title on the grid
     and above the price on the PDP
   - **Long description** — shown as the italic "story" lede on the PDP
   - **Regular price**
   - **Product image** + **Gallery** (at least 3 images → drives the sticky
     vertical thumb gallery)
   - **Attributes** (Product data → Attributes) — each attribute becomes a
     spec row in the PDP "Materials & dimensions" accordion. Add e.g.
     `Height: 21.4 cm`, `Capacity: 1.2 L`.
   - *(Optional)* **Custom field** named `_driftwell_maker_bio` — content
     shown in the PDP "The maker" accordion.
   - Mark any genuinely-new items as **Featured** (star icon) — they get the
     amber "Just in" tag on the grid.
3. Click **/shop** to confirm the asymmetric grid (tile 1 & 6 tall, tile 4
   wide).
4. Click any product → PDP should render with the gallery, buybox, spec
   accordion, and related products.

---

## 6. Menus

**Appearance → Menus → Create a new menu** for each of these locations:

| Location | Shown in |
|---|---|
| Primary (top nav) | Homepage top nav — Shop, Collections, etc. |
| Footer column 1 | First footer column |
| Footer column 2 | Second footer column |
| Footer column 3 | Third footer column |

Each footer menu's *menu name* becomes the column heading (e.g. "Shop",
"Studio", "Care").

---

## 7. Copy overrides (Customizer)

**Appearance → Customize → Additional CSS** is where you *don't* put anything
anymore — that's the whole point of this theme. But editable copy lives here:

Create the following theme mods (from the Customizer, or with WP-CLI):

| Mod key | Default | Use |
|---|---|---|
| `driftwell_announce` | `Complimentary shipping…` | Announce bar text |
| `driftwell_hero_title` | `Objects for a <em>softer</em>…` | Hero headline (HTML OK) |
| `driftwell_hero_lede` | Studio pitch | Hero sub-copy |
| `driftwell_hero_image` | picsum placeholder | Hero image URL |
| `driftwell_pull_quote` | Founder quote | Editorial pull-quote body |
| `driftwell_pull_cite` | `— Inês Mendes, founder` | Pull-quote attribution |
| `driftwell_signup_shortcode` | `[newsletter_form]` | Your Mailchimp/Klaviyo/MailPoet shortcode |
| `driftwell_pdp_shipping` | Shipping copy | PDP shipping & returns accordion |

Quickest way to set from your terminal if you have WP-CLI:

```bash
wp theme mod set driftwell_hero_title 'Objects for a <em>softer</em><br />life.'
wp theme mod set driftwell_announce   'Free shipping over $120 — through Sunday.'
```

Or add a `driftwell_customizer.php` file later if you want GUI fields.

---

## 8. Newsletter signup

The homepage has a dark signup block. By default it renders the shortcode
`[newsletter_form]`. Replace it with whatever your email tool provides:

- **MailPoet** → `[mailpoet_form id="1"]`
- **Mailchimp for WP** → `[mc4wp_form id="123"]`
- **Klaviyo** → embed their form and wrap it in the shortcode plugin, or
  paste its JS snippet and set `driftwell_signup_shortcode` to an empty string.

Set via Customize → or theme mod `driftwell_signup_shortcode`.

---

## 9. Fonts — self-host later (recommended for EU / GDPR)

Currently `functions.php` loads Cormorant Garamond and Montserrat from
Google Fonts. For GDPR compliance + faster loads, install the free
**OMGF (Host Google Fonts Locally)** plugin and it will automatically detect
+ self-host both fonts with no code changes.

Or manually:

1. Download the WOFF2 files from [google-webfonts-helper](https://gwfh.mranftl.com/).
2. Drop them into `driftwell-child/assets/fonts/`.
3. Replace the `driftwell_enqueue_fonts()` function in `functions.php` with
   `@font-face` declarations pointing to the local files.

---

## 10. Troubleshooting

| Symptom | Fix |
|---|---|
| "Stylesheet is missing" on install | You zipped the parent folder instead of its contents, or the zip has a `.DS_Store`. Re-zip with `zip -r ... -x ".*"`. |
| Homepage looks like Blocksy default | Did you set the page template to "DriftWell Home" *and* set Reading → A static page? Both are required. |
| Shop grid is all one size | Clear WP + WooCommerce transients: **WooCommerce → Status → Tools → Clear transients**. |
| Product gallery not swapping on thumb click | Another plugin (e.g. a zoom plugin) is intercepting Woo's gallery. Deactivate it, or remove the `wc-product-gallery-*` theme supports in `functions.php`. |
| Serif font not loading | Check browser DevTools → Network for `fonts.googleapis.com`. If blocked by an ad-blocker, self-host (step 9). |
| CSS not updating after edit | Flush cache (most hosts) + hard-refresh (Cmd/Ctrl+Shift+R). The version constant is `DRIFTWELL_VERSION` in functions.php — bump it to bust caches. |
| Blocksy's header still showing on homepage | Confirm Blocksy Companion is installed so the `blocksy:header:enabled` filter fires. Otherwise use its "Disable header/footer" page option. |

---

## 11. What to build next

The static prototype in the parent repo still has two pages not yet ported:

- **Cart page** — WooCommerce provides `woocommerce/cart/cart.php` — we'd
  override it to match the PDP's table style.
- **Checkout page** — `woocommerce/checkout/form-checkout.php` — single
  column, serif labels, amber accent on the Place Order button.

Both are straightforward ports. Ping me and I'll add them to the theme.

---

## License

GPL-2.0-or-later, per WordPress convention.
