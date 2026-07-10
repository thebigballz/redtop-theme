# Redtop Consultancy — WordPress Theme

**Version:** 1.0.0  
**Requires WordPress:** 6.0+  
**Requires PHP:** 7.4+

---

## Installation

1. Upload the `redtop-theme` folder to `/wp-content/themes/`
2. Go to **Appearance → Themes** and activate **Redtop Consultancy**
3. Go to **Appearance → Menus** → create a menu and assign it to **Primary Navigation**
4. Go to **Appearance → Customize** → **Redtop Theme Options** to configure all content
5. Upload your logo at **Appearance → Customize → Site Identity → Logo**

---

## Customisation via WordPress Customizer

Navigate to **Appearance → Customize → Redtop Theme Options**:

| Section | What you can change |
|---|---|
| **Brand Colours** | Primary/accent colour, dark background colour |
| **Hero Section** | Badge text, heading, subtext, button labels, stat numbers |
| **About Section** | Heading, paragraphs, vision & mission statements |
| **Contact Details** | Address, phone, email, all social media URLs |
| **Footer** | Tagline text, copyright line |

Changes are **live-previewed** in the Customizer.

---

## Managing Content via Custom Post Types

After activation, new menu items appear in your WordPress admin:

### Services (Appearance → Services)
- Add each service as a post
- Set the **Font Awesome Icon** in the meta box (e.g. `fas fa-cloud`)
- Use the **Excerpt** field for the card description
- Drag to reorder using a plugin like **Simple Page Ordering**

### Testimonials
- Add client testimonials with author name, role, company, and star rating
- The testimonial body goes in the main content editor

### Industries
- Add each industry with an icon and short description

### Team Members
- Add team bios with photos (future use)

---

## Shortcodes

You can embed sections anywhere using shortcodes:

```
[redtop_services count="6"]        — renders service cards from CPT
[redtop_testimonials count="3"]    — renders testimonial cards from CPT
```

---

## PesaPal Payment Integration

The checkout modal is **ready for PesaPal v3 API**. To go live:

1. Register at [https://www.pesapal.com](https://www.pesapal.com) as a merchant
2. Get your **Consumer Key** and **Consumer Secret** from the PesaPal dashboard
3. Open `functions.php` and find the `redtop_handle_checkout()` function
4. Replace the demo block with the PesaPal API calls (full instructions are in comments)
5. The flow:
   - POST to `/v3/api/Auth/RequestToken` → get bearer token
   - POST to `/v3/api/URLSetup/RegisterIPN` → register your IPN URL (one-time)
   - POST to `/v3/api/Transactions/SubmitOrderRequest` → get redirect URL
   - Return `redirect_url` in the AJAX response → JS redirects the client to PesaPal

**Sandbox:** `https://cybqa.pesapal.com/pesapalv3`  
**Live:** `https://pay.pesapal.com/v3`  
**Docs:** [developer.pesapal.com](https://developer.pesapal.com/how-to-integrate/e-commerce/api-30-json/getting-started)

---

## Recommended Plugins

| Plugin | Purpose |
|---|---|
| **Elementor** | Drag-and-drop page builder — works alongside this theme |
| **WPForms Lite** | Replace the contact form with a managed form builder |
| **Yoast SEO** | Full SEO control |
| **WP Rocket** | Performance caching |
| **UpdraftPlus** | Automated backups |
| **Simple Page Ordering** | Reorder CPT posts via drag & drop |
| **Advanced Custom Fields (ACF)** | Add extra fields to CPTs without code |
| **Contact Form 7** | Alternative contact form |

---

## File Structure

```
redtop-theme/
├── style.css                    ← Theme declaration + CSS variables
├── functions.php                ← Theme setup, CPTs, Customizer, AJAX, shortcodes
├── index.php                    ← Front page (loads all section parts)
├── header.php                   ← <head>, navigation
├── footer.php                   ← Footer HTML, widget areas, modal includes
├── single.php                   ← Single post template
├── page.php                     ← Static page template
├── 404.php                      ← 404 error page
├── screenshot.png               ← Theme thumbnail in WP admin
├── assets/
│   ├── css/theme-main.css       ← All theme CSS rules
│   └── js/theme-main.js         ← All JS (animations, AJAX, modals)
└── template-parts/
    ├── section-hero.php
    ├── section-trust.php
    ├── section-about.php
    ├── section-metrics.php
    ├── section-services.php
    ├── section-operations.php
    ├── section-shop.php
    ├── section-why-us.php
    ├── section-process.php
    ├── section-industries.php
    ├── section-testimonials.php
    ├── section-cta.php
    ├── section-contact.php
    ├── modal-checkout.php
    └── modal-policy.php
```

---

## Frequently Asked Questions

**Can I use Elementor with this theme?**  
Yes. Elementor works with any WordPress theme. You can use it to build inner pages while this theme handles the front page.

**How do I change the hero image/background?**  
The hero uses a CSS gradient. To change it, go to `assets/css/theme-main.css` and edit the `.hero-bg` and `.orb` rules, or add a custom CSS rule via **Appearance → Customize → Additional CSS**.

**How do I add my logo?**  
Go to **Appearance → Customize → Site Identity → Logo** and upload your image. Recommended: PNG with transparent background, min 240px wide.

**Can I hide a section?**  
Yes — go to **Appearance → Customize → Additional CSS** and add:  
`.operations { display: none; }` (replace `.operations` with the section class)

---

*Redtop Consultancy Ltd · P.O Box 4568-20100, Nakuru, Kenya*
