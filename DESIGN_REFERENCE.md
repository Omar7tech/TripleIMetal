# Design Reference — simteclb.com

The site owner likes the look and feel of **simteclb.com** (Simtec, steel engineering & contracting, Beirut/Yerevan).
This file records its **design system and patterns**, analysed on 2026-12-14 at a 1440px desktop viewport, so the new Triple I Metal site can follow the same direction.

**Use it for style, layout and motion only.** Do not copy Simtec's text, photos, logos, project names or brand. All content comes from `OLD_WEBSITE_CONTENT.md` and the client.

Simtec's stack, for context: WordPress + Elementor + the "Archub" theme by Liquid Themes, Slider Revolution hero, GSAP (ScrollTrigger, SplitText, CustomEase), Flickity carousels, Isotope filter grid, Fresco/Lity lightboxes and a Join.chat WhatsApp bubble.
Our equivalents: Laravel Blade + Tailwind 4, GSAP (+ ScrollTrigger/SplitText), Embla Carousel, GLightbox and Motion. All are already installed.

---

## 1. Overall feel

- **Clean, architectural, monochrome.** The page is white, with charcoal blocks for contrast. The photography carries all the colour.
- **Big confident headings** in Outfit SemiBold with tight letter-spacing, over small grey body text.
- **Blueprint mood.** Faint vertical grid lines run behind the whole page, and line-art isometric building drawings sit behind the big numbers.
- **Square-ish UI.** Buttons have 0 radius. Cards have a small 6px radius and a big soft shadow.
- **Motion everywhere, but subtle.** Headings reveal line by line, columns slide or fade in on scroll, counters count up and carousels drag.

---

## 2. Design tokens

### Typography

- **Font:** **Outfit** at weights 400 / 500 / 600 / 700. It's already set up in this project.

| Role | Size | Line height | Weight | Letter spacing | Other |
|---|---|---|---|---|---|
| Hero / section H2 (light bg) | 46px | 1.08 | 600 | -0.01em (-0.46px) | color `#2d2d2d` |
| Section H2 on dark bg | 55px | 48px (≈0.87, very tight) | 600 | -0.03em (-1.65px) | white |
| Card title (services) | 24px | ~1.15 | 600 | normal | UPPERCASE, white |
| Project card title | 17px | 1.2 | 600 | normal | white, **vertical** text (`writing-mode: vertical-rl` rotated 180°), prefixed with "—" |
| Eyebrow / tag label | 10px | 1.2 | 600 | 1px | UPPERCASE, in a small pill (see components) |
| Small heading (H5) | 14px | 1.2 | 600 | normal | e.g. "Projects completed this year." |
| Body | 16px | 1.56 (24.96px) | 400 | normal | color `rgba(45,45,45,.74)` |
| Main nav links | 12px | — | 700 | 1px | UPPERCASE, padding 10px 15px |
| Stat number | ~90–110px | 1 | 700 | tight | near-black `#151515` |
| Stat label | 15px | — | 700 | — | grey body color |
| Inner page hero title | ~44px | — | 700 | — | UPPERCASE white, with a small UPPERCASE 12px subtitle under it |

### Colors

| Token | Value | Use |
|---|---|---|
| `ink` | `#151515` (rgb 21,21,21) | Strongest text, stat numbers |
| `charcoal` | `#2d2d2d` (rgb 45,45,45) | Headings, **dark section background**, footer background, primary button background |
| `body` | `rgba(45,45,45,.74)` | Paragraph text |
| `steel` | `#818589` (rgb 129,133,137) | Secondary button ("Call me back"), small labels |
| `muted` | `#69727d` / `#bab6b6` | Meta text, inactive filters |
| `line` | `#e9e9ea` | Hairline borders (sticky sub-nav bottom border) |
| `surface` | `#ffffff` | Page |
| `surface-2` | `#f6f6f6` / `#f4f4f4` | Light alternate blocks |
| `overlay` | `rgba(0,0,0,.25)` → `rgba(0,0,0,.4)` | Image overlays |
| `deep-teal` | `rgba(0,46,66,.83)` | Active state in the sticky section nav |
| `whatsapp` | `#25d366` | Floating WhatsApp button |
| Grid-line color | `#16171e` at **7% opacity** | Background vertical lines |

On dark sections: text is white, the tag pill background is `rgba(255,255,255,.06)`, and arrow buttons are outlined in white.

**For Triple I Metal:** keep the same charcoal / white / steel-grey system. It already matches our silver pyramid logo. If we ever want an accent, a cool steel tone fits better than a bright colour.

### Layout and spacing

- **Container:** 1170px content width. The header and section nav stretch to about 1425px (near full width).
- **Section padding:** 70–100px on top and 60–90px at the bottom. The dark services block uses 70px top and 90px bottom.
- **Grid:** 3-column card grids (project archive), 2-column text+visual intro, and 3–4 column stat rows with thin vertical dividers.
- **Background grid lines.** `main` has a repeating SVG background with three 1px vertical lines 480px apart, centered, `repeat-y`, colour `#16171e` at 7% opacity. They're visible through every white section and over the dark one. This is the signature "blueprint" detail.
  - Tailwind/CSS idea: a fixed full-height layer with 3 absolutely positioned 1px lines at `50% - 480px`, `50%` and `50% + 480px`, plus `pointer-events: none`.

### Shape and depth

- **Buttons:** `border-radius: 0`, and a 0.3s colour transition on hover.
- **Cards:** `border-radius: 6px`, `overflow: hidden`, shadow `0 40px 80px rgba(0,0,0,.18)`. The shadow transitions over 0.65s with `cubic-bezier(.19,1,.22,1)`.
- **Header shadow:** `-2px 3px 90px -20px rgba(0,0,0,.25)`, very soft and wide.
- **Signature easing:** `cubic-bezier(0.19, 1, 0.22, 1)` (expo-out). GSAP uses `power4.out`.

---

## 3. Components

### Top bar + header (sticky)
- **Thin top bar:** email (with icon) on the left, social icons (Facebook, Instagram, LinkedIn) on the right, with thin separators.
- **Main header** is white with the logo on the left. The centered nav is uppercase 12px bold with 1px tracking, and the active link has a short underline. On the right a stacked block reads "call for appointment" (tiny grey) above the phone number (bold).
- On scroll the header becomes `position: fixed` with the soft wide shadow.
- The nav uses a hover-underline effect and fade-in submenus.

### Sticky section navigation (home page)
- A second white bar pinned under the header (GSAP ScrollTrigger pin) with a bottom border `#e9e9ea`.
- It holds 4 equal columns (Recent Projects ▾ · Our Services ▾ · Clients ▾ · Contact ▾) that link to page anchors.
- **Each column has a grey progress bar along its bottom** that fills as you scroll through that section. It works as a scroll-spy and progress indicator, and the active item turns deep teal.

### Hero (home)
- A full-width image slider (Slider Revolution) at about 900px tall: architectural project photos, side arrows (‹ ›) and round pagination dots bottom-center.
- No text over the photos. The images speak for themselves.

### Intro / "Why us" block
- **Left column:** a tag pill ("WHY SIMTEC?"), a large 46px H2 over 3–4 lines, a body paragraph, then a dark **"KNOW MORE"** button (charcoal background, white uppercase text, square corners).
- **Right column:** a line-art isometric building drawing (grey strokes) with a huge counter on top ("30+") and a small caption above it ("Projects completed this year.").
- The two columns slide in from the left and right (x ±30px plus fade).

### Tag / eyebrow pill
- 10px uppercase, weight 600, 1px tracking, padding `0 15px`, about 26px tall, radius 2px.
- Light background on white, and `rgba(255,255,255,.06)` on dark.

### Latest projects carousel
- A centered H2 ("Latest Projects"), then a Flickity carousel that **bleeds off the right edge** of the container (`fullwidthSide`).
- **Cards:** landscape photos (about 377×282), 6px radius, big soft shadow. The title is **vertical along the right edge** ("— Beirut Souks"), white over a dark gradient on that side.
- **Arrows:** square white/grey buttons with ← → icons, overlaid bottom-left of the first card.
- Below it sits a centered dark **"VIEW ALL PROJECTS"** button.

### Services carousel (dark section)
- A charcoal `#2d2d2d` section. Its top row holds a tag pill ("OUR SERVICES"), a big white 55px H2 with very tight line-height on the left, a short white paragraph in the middle, and **round outlined arrow buttons** (○‹ ○›) on the right.
- **Cards:** tall photos (about 370×360) with a dark gradient at the bottom and the title in 24px uppercase white.
- **Hover:** the title slides up and a hidden **"Know More"** button (grey, square) slides in below it. GSAP slide-element hover: title and description swap.
- The section's columns enter with `y: 30px, rotationX: 10°, opacity 0 → 0` (a slight 3D tilt-in).

### Stats row
- 3 columns separated by thin vertical lines: **50+** years of experience, **500+** executed projects, **10+** countries.
- Huge bold numbers with a small bold grey label under each. The numbers **count up** when scrolled into view (`ld_counter`).

### Partners / clients logo carousel
- A centered H2 ("Partners in Success") with a horizontal logo strip (about 6 visible), arrows at both ends, and infinite wrap-around.

### Map
- A full-width embedded Google Map, about 450px tall, before the footer.

### Footer (dark)
- Charcoal background, white text, in 4 columns:
  1. White logo and a 2-line tagline.
  2. **CONTACT US:** phone (large), "Have a project in mind?" prompt, then the email (large).
  3. A link list (About, Services, Projects, Clients).
  4. **FOLLOW US:** Facebook / Instagram / LinkedIn as text links.
- Column headings are tiny uppercase 10px with 1px tracking.
- The bottom bar has the copyright on the left, social icons on the right and a hairline divider above.

### Floating WhatsApp button
- A green circle, bottom-right, that shows a "Need help?" bubble after a while. This is important for us: the old site already uses WhatsApp (+1 713-935-5076).

### Cookie bar
- A white rounded pill, bottom-center, with an "Accept" button.

---

## 4. Inner pages

### Page hero (Services, Projects, etc.)
- A full-width photo about 480px tall with a dark gradient rising from the bottom.
- Bottom-left: a big **UPPERCASE white title** ("SERVICES", "LATEST PROJECTS") with a small uppercase subtitle under it ("PRECISION ENGINEERING, RELIABLE SOLUTIONS").

### Services page
- An intro with two lists ("Our expertise includes", "In-house fabrication expertise") on the left, and the line-art building with a big "50+" (years of experience) counter on the right.
- Then a large photo on the left with a **white card overlapping it** on the right. The card holds an **accordion** of services (title and "+" icon, hairline dividers).

### Projects page
- **Filter tabs** with counts in superscript (All⁷⁹ Balustrade⁸ Canopy¹⁵ Cladding¹⁴ Facade¹⁶ Fence⁵ Gate⁸ Louvres² Stair²³ Steel Structure¹⁶). The active tab is dark and inactive ones are light grey. Isotope animates the filtering.
- A 3-column grid: photo (about 4:3, slight radius), then the title (20px semibold, centered), then the category (small grey).

### Single project page
- An image carousel at the top with small line-style dots, then "PROJECT DETAILS" (uppercase bold), the location, the "Project overview:" text, and prev/next project navigation with a grid icon in the middle.

### Contact page
- Location cards, each with a map and an "Open in Google Maps" pill button, then a dark full-width strip with the region name, phones and email.
- The footer follows.

---

## 5. Motion catalogue (to recreate with GSAP / Motion)

| Effect | Where | Recipe |
|---|---|---|
| Split-line heading reveal | Most H2s | SplitText by **lines**: lines rise from `y: 100%` inside a mask, staggered, `power4.out` |
| Column slide-in | Intro columns | left col `x: -30px, opacity 0 → 0`; right col `x: 30px → 0`, `power4.out` |
| 3D tilt-in | Section columns | `y: 10–30px, rotationX: 10–20°, opacity 0 → 0, 0°, 1` |
| Scale-in | Some widgets | `scale 0.8 → 1, opacity 0 → 1` |
| Stagger children | Lists / cards | `y: 30 → 0, opacity 0 → 1`, duration 1.2s, stagger 0.12s, start delay 0.25s, triggered in view |
| Counter count-up | Stats, "30+" | Numbers animate from 0 when in view |
| Card shadow and title | Project cards | Title fades/slides in with a 0.6s delay; shadow eases with `cubic-bezier(.19,1,.22,1)` |
| Hover slide-element | Service cards | Title moves up and the hidden "Know More" button slides in |
| Pinned section nav with progress | Home | ScrollTrigger pin plus a per-section progress bar |
| Sticky header | All pages | Becomes fixed with a soft shadow on scroll |
| Hero slider | Home | Crossfading image slides, with arrows and dots |
| Draggable carousels | Projects, services, partners | Free drag, bleeding off the right edge, with custom arrows |
| Filter grid | Projects page | Animated filtering by category |
| Lightbox | Galleries | Full-screen image viewer (we use GLightbox) |

---

## 6. How this maps to Triple I Metal

Suggested section plan for the new home page, using this design language with our own content:

1. Top bar (email, socials) and sticky header (logo mark + wordmark, nav, "Call for a quote" and the phone number).
2. Hero: a full-width slider of real Houston project photos, optionally with the pyramid logo animation.
3. "Why Triple I Metal": tag pill, big heading, the 23+ years story and founder line, a "Know more" button, and a line-art drawing with a **23+** counter.
4. Latest projects carousel: real photos from canopies, gates, stairs and fences, with vertical titles.
5. Services, dark section: Fences & Rails, Gates, Canopies, Stairs and Steel Structures, plus Aluminum Panels / Stainless / Glass as past expertise. Hover reveals "Know more".
6. Stats row: 23+ years, projects completed, services, and similar (numbers to be confirmed by the client).
7. Optional clients/partners strip, if the client has logos.
8. Contact block and a map of 4069 Hollister Rd, Houston.
9. Dark footer, plus the floating WhatsApp button (+1 713-935-5076).

Inner pages follow the same pattern: photo page-hero, a projects grid with category filters (Fences, Gates, Canopies, Stairs, Steel Structure, Aluminum Panels), a project/gallery page with a lightbox, About, and Contact.

The background grid lines and line-art drawings tie in naturally with our pyramid mark and give the site its "engineering blueprint" feel.
