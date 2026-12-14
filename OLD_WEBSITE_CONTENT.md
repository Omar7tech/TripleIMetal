# Old Website Content — tripleimetal.com

Reference snapshot of the client's **old** website, scanned on 2026-12-14, to guide the content of the new Laravel site in this project.
The old site was built with Hostinger Website Builder (Zyro). Text below is copied as-is (typos included) and flagged where it needs fixing.

---

## 1. Business summary

| Item | Value |
|---|---|
| Company | **Triple I Metal®** (registered mark used in footer) |
| What they do | Fabrication & installation of metal works: steel structures, ornamental and miscellaneous metal — fences & rails, gates (manual & automatic), canopies, stairs. Background also in stainless steel, aluminum composite panels (ACP) and tempered glass. |
| Experience | "23+ years of Expertise" / "Over 23 years of passion and expertise" |
| Founder & CEO | **Aref Chhaidi** (photo on About page) |
| Origins | Founder previously led and operated **Art's Motion**, a metal fabrication company in **Lebanon** (ACP, stainless steel, tempered glass systems). Operations then expanded to **Houston**. |
| Current focus (Houston) | Fences, gates, canopies and steel structures |
| Address | 4069 Hollister Rd, Houston, TX 77080 |
| Phone 1 | +1 713-935-5115 (`tel:+17139355115`) |
| Phone 2 / WhatsApp | +1 713-935-5076 (`tel:+17139355076`, WhatsApp link: `https://wa.me/17139355076?text=Hello%20,%20Triple%20I%20Metal%20.`) |
| Email | tripleimetal@gmail.com |
| Copyright line | © 2026 Triple I Metal®. All rights reserved. |

---

## 2. Site map (old)

Main navigation: **Home · About Us · Contact Us · Our Projects** (mobile menu also lists Canopies · Gates · Stairs)

| URL | Page |
|---|---|
| `/` | Home |
| `/about-us` | About Us |
| `/contact-us` | Contact Us |
| `/our-projects` | Our Projects (template placeholder content — see notes) |
| `/canopies` | Canopies gallery |
| `/gates` | Gates gallery |
| `/stairs` | Stairs gallery |
| `/aluminum-panel-services` | Aluminum Panels gallery (linked from the "Fences & rails" card by mistake) |

Every page shares the same header (logo + nav) and footer (Address / Contact Us block with phones, email, address, copyright).

---

## 3. Page content

### 3.1 Home `/`

**SEO**
- Title: `Expert Stainless Steel Services & Custom Glass Fabrication | Triple I Metal`
- Description: `Explore our expert stainless steel services, aluminum composite panels, and tempered glass installations. We deliver precision, quality, and trusted reliability.`
- Keywords: `stainless steel services, aluminum composite panels, tempered glass installation`

**Hero**
- Headline: **Expert Fabrication & Installation.**
- Large logo mark
- Sub-line: *Steel " Structure , Ornamental & Miscellaneous ".* (formatting broken on old site; intended meaning: Steel Structure, Ornamental & Miscellaneous)
- Badge/heading: **23+ years of Expertise**

**Our Services**
- Intro: *Expertise in fences, gates, canopies, and steel structures.*
- Service cards (each with 3–4 photos + "See More"):
  1. **Fences & rails** — Custom steel, iron fences and balcony rails for residential and commercial projects. → (links to `/aluminum-panel-services`, wrong target)
  2. **Gates** — Tailored fabrication and installation of all types of gates (manual & automatic). → `/gates`
  3. **Canopies** — Steel canopy structures providing durable coverage for homes and businesses. → `/canopies`
  4. **Stairs** — Custom steel staircases and structural steps designed for residential and commercial properties. → `/stairs`
- Full-width photo strip of 3 stair/steel photos below the cards.

**Get in touch** (contact form) — fields: Name*, Last name*, Email*, Message*, button "Submit".

### 3.2 About Us `/about-us`

**SEO**
- Title: `About Us - about us page | Triple I Metal`
- Description: `Discover our commitment to quality and precision on our About Us page. We personally oversee every project, ensuring every detail reflects our dedication to artistry and earning our clients' trust.`

**Content**
- Heading: **About Us**
- *Over **23 years** of passion and expertise in manufacturing and installing all metal works, including steel, stainless steel, aluminum composite panels, and tempered glass.*
- Heading: **Our Past Expertise**
- *Before expanding our operations to Houston, our founder led and operated Art's Motion, a metal fabrication company based in Lebanon. Through Art's Motion, we successfully completed a wide range of specialized projects including aluminum composite panels, stainless steel works, and tempered glass systems.*
- *These projects strengthened our craftsmanship, technical experience, and execution standards.*
- *Today, while our focus in Houston is on fences, gates, canopies, and steel structures, the foundation of our work is built on years of international experience.*
- Founder block: **Aref Chhaidi** — *Founder & CEO, Triple I Metal ®* — *Leading Triple I Metal with passion and expertise* (photo: `aref-chhaidy-squarje-YZ9EooPRKpsVygLR.PNG`)

### 3.3 Contact Us `/contact-us`

- Title: `Contact Triple I Metal | Triple I Metal`
- Description: `Get in touch with Triple I Metal for expert fabrication and installation of steel, stainless steel, aluminum composite panels, and tempered glass.`
- Content: **Get in touch** form (Name*, Last name*, Email*, Message*, Submit) + footer contact block. No map.

### 3.4 Our Projects `/our-projects`

- Title: `Our Projects | Triple I Metal` (no description)
- **Placeholder template content — NOT real projects, do not reuse:** "Sunshine Bay Residence", "Bridgewater Joy Residence", "Pleasantview Gem Inn" with Unsplash stock photos and real-estate text.

### 3.5 Canopies `/canopies`

- Heading: **Canopies**
- Text: *Steel canopy strictures providing durable coverage for homes and businesses.* (typo: "strictures" → "structures")
- Gallery: 14 real project photos.

### 3.6 Gates `/gates`

- Heading: **Gates**
- Text: *Tailored fabrication and installation of all types of gates (manual & automatic).*
- Gallery: 5 real project photos.

### 3.7 Stairs `/stairs`

- Heading: **Stairs**
- Text: *Custom steel staircases and structural steps designed for residential and commercial properties.*
- Gallery: 17 real project photos.

### 3.8 Aluminum Panels `/aluminum-panel-services`

- Title: `Premium Aluminum Panel Services | Triple I Metal | Triple I Metal`
- Description: `Triple I Metal offers premium aluminum panel services, specializing in custom fabrication and installation. Experience exceptional durability and modern finishes for your aluminum panels, tailored to meet your specific needs.`
- Heading: **Aluminum Panels**
- Text: **lorem ipsum placeholder** ("Neque porro quisquam est…") — needs real copy.
- Gallery: 27 photos (`img-20251027-wa0002` … `wa0028`).

Note: canopies, gates and stairs pages all reuse the same generic SEO title/description (`Expert Stainless Steel Services by Triple I Metal`) — the new site should give each its own.

---

## 4. Images on the old site

All hosted on Zyro CDN. Original-size URL pattern:
`https://assets.zyrosite.com/A85MLwGl1NSZglKl/<filename>`

- **Logo:** `33e43a47-24da-4071-8657-c8b2fff4cfb9_removalai_preview-A85MLwLKaOiMzweX.png` (already recreated as SVG in `public/images/brand/`)
- **Home banner:** `untitled-design-AQEeaDXr67sqjLRW.png`
- **Founder:** `aref-chhaidy-squarje-YZ9EooPRKpsVygLR.PNG`
- **Fences & rails (home card):** `whatsapp-image-2026-02-28-at-10.50.59-pm-SgWW07AaNFh6nm78.jpeg`, `whatsapp-image-2026-02-28-at-10.47.55-pm-lOSHuf1ICpRvitUy.jpeg`, `whatsapp-image-2026-02-28-at-10.46.27-pm-5fj7Nj3m0Apc7nRY.jpeg`
- **Gates:** `whatsapp-image-2026-07-15-at-f7.40.07-am-5h57bsg9PYJ90ZbP.jpeg`, `whatsapp-image-2026-07-15-at-7.f40.07-am-GnhPFMJernoPwl77.jpeg`, `whatsapp-image-2026-07-15-at-7.40.07-am-931TjvWfieuIqhwe.jpeg`, `whatsapp-imagde-2026-07-15-at-7.40.07-am-eH2Sx5YweWCQQnRf.jpeg`, `whatsapp-image-2026-02-28-at-10.44.12-pm-NkFwLADVCd1Nwp1x.jpeg`
- **Canopies:** `whatsapp-image-2026-07-15-at-7.37g.27-am-bC3xUbizKN9UCl5H.jpeg`, `whatsapp-image-202g6-07-15-at-7.38.40-am-msPNmT2bkdzwEshM.jpeg`, `whatsapp-image-2026-07-15-at-7f.37.27-am-RGP1tgPJo93BTfaS.jpeg`, `whatsapp-image-2026-03-01-at-12.58.22-am-A17sLKbiJV3AvaGY.jpeg`, `whatsapp-image-2026-07-15-at-7.37.27-am-vjx6YOisSmT97sMl.jpeg`, `whatsapp-image-202d6-07-15-at-7.37.27-am-S5wuUp8DQCyXI4RS.jpeg`, `whatsapp-image-2026-02-28-at-10.58.21-pm-LLVVUlPLy6YDROhB.jpeg`, `whatsapp-image-2026-02-28-at-10.58.52-pm-AucoQHcjJNTXbhsZ.jpeg`, `whatsapp-image-2026-07-1g5-at-7.37.27-am-Qo8oba7J3711TxEz.jpeg`, `whatsapp-image-2026d-07-15-at-7.37.27-am-vRVtQEmnFliGSu26.jpeg`, `whatsapp-image-2026-02-28-at-10.56.07-pm-AA5fW7Q9p0hvZrxW.jpeg`, `whatsapp-image-2026-07-1d5-at-7.37.27-am-WOyL5Y3Iyd7s8p1U.jpeg`, `whatsapp-image-2026-07-15-at-7gg.38.41-am-ZS4ktDhoobYHJ41O.jpeg`, `whatsapp-image-2026-02-28-at-10.55.04-pm-XTFk5qKAGH5DEdhI.jpeg`
- **Stairs:** `whatsapp-irmage-2026-07-15-at-7.51.31-am-gDcvDone4qraZp8Q.jpeg`, `whatsapp-image-2026-07-15-at-7.48.49-am-f18QvVaN2Za6j1Uc.jpeg`, `dsdf-2eWzPNt2ErrZJwy5.jpeg`, `whatsapp-image-2026-03-01-at-1.12.49-am-g94qfGKneJa0dG1s.jpeg`, `whatsapp-image-2026-03-01-at-1.12.43-am-j0VTxN0GjXCp0mn8.jpeg`, `whatsapp-image-2026-07r-15-at-7.51.31-am-valfhLoAchfBC8ei.jpeg`, `whatsapp-image-2026-07-15-at-7.48.5d0-am-u1iyyCV9l6OBg3aR.jpeg`, `whatsapp-image-20526-03-01-at-1.12.43-am-VkMjI1RoCU09BkTI.jpeg`, `whatsapp-image-2026-03-01-at-1.12.48-dam-nvcWqHpH7WjdZcgp.jpeg`, `whatsapp-image-2026-07-15-at-7.51.31-ram-21SB1QDSINDccq3r.jpeg`, `whatsapp-image-2026-07-15-at-7.4d8.50-am-rG6IE9BROxUt9tVT.jpeg`, `whatsapp-image-2026-03-01-at-1.12.423-am-3QO5AxyrQmGAvPyO.jpeg`, `whatsapp-image-2026-03-01-at-1.12.48-am-sZz7CO6TVMR5mdhD.jpeg`, `whatsapp-image-2026-07-15-at-7.51.31-am-3ZhJWlqUZP1fOnjC.jpeg`, `whatsapp-image-202f6-07-15-at-7.51.31-am-lAZtTCajzJLWwm2y.jpeg`, `whatsapp-image-2026-03-01-at-1.12.s44-am-ui3gS0FlL00oscqX.jpeg`, `whatsapp-image-2026-03-01-at-1.12.45-am-qZwyat5JqC8TahI7.jpeg`
- **Home stairs strip extra:** `whatsapp-image-23026-03-01-at-1.12.43-am-QL6GCeCsBK0BPt3k.jpeg`, `whatsapp-image-2026-03-01-at-1.12.4d6-am-7HaSxwTmvWmKI7eb.jpeg`
- **Aluminum panels:** `img-20251027-wa0002-AGBze2zk6qtLqnOK.jpg` through `img-20251027-wa0028-mp84pW4rbkTbD59L.jpg` (27 files)

---

## 5. Problems on the old site to fix in the new one

1. "Our Projects" page is untouched template filler (fake residences, stock photos).
2. Aluminum Panels page body is lorem ipsum.
3. "Fences & rails" → See More points to the aluminum panels page; there is no fences page.
4. Canopies text typo: "strictures".
5. Hero sub-line has broken quote marks: `Steel " Structure , Ornamental & Miscellaneous ".`
6. Canopies/Gates/Stairs share one generic SEO title + description; Our Projects has none; About title reads "About Us - about us page".
7. Footer "Address" heading has no address under it (address is listed under "Contact Us").
8. No map, no service area, no testimonials, no FAQ, no quote request beyond a basic form.
9. Images have empty alt text and WhatsApp-style filenames.
10. Messaging is split between stainless steel / ACP / glass (SEO) and fences / gates / canopies / stairs (actual Houston focus) — the new site should lead with the Houston focus and present ACP / stainless / glass as past expertise.
