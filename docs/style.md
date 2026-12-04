# Style guide: Kutitap Collective website

> Matches the site as built (December 2026). Based on [brief.md](brief.md).
> All colours and fonts live as variables at the top of `assets/css/style.css`:
> change them there, not page by page.

**Idea:** *kutitap* means "twinkle", so the site is a **night sky with a gold star**, mixed
with the fun of a **live stream**: channels, "on air" badges, chat bubbles, tickets and posters.
Bold and playful, never corporate.

---

## 1. Colours

### Main palette
| Name | Variable | Hex | Use |
|------|----------|-----|-----|
| Ink | `--color-ink` | `#1B1530` | Header, footer, night-sky bands, body text, card borders |
| Electric violet | `--color-primary` | `#4C2BD4` | Headings accents, links, eyebrows, sticker shadows |
| Deep violet | `--color-deep` | `#2A1580` | Gradients and hover |
| Sunny yellow | `--color-accent` | `#FFC93C` | Main buttons (with ink text), the star, highlights on dark |
| Light violet | `--color-soft` | `#ECE8FF` | Chips, icon circles |
| Page background | `--color-bg` | `#F7F5FF` | Page background |
| Surface | `--color-surface` | `#FFFFFF` | Cards |
| Muted | `--color-muted` | `#5B5670` | Notes, captions, small print |
| Border | `--color-border` | `#DDD8F0` | Quiet borders |

### Programme colours
Each programme has its own colour, passed to components as `--ch` (or `--tile`).
They are **backgrounds, borders and shadows only, always with ink text**, never text on light.

| Programme | Hex |
|-----------|-----|
| Alliance de GTK | `#A799FF` lilac |
| Izar Connect Institute | `#38BDF8` sky |
| Weekend Palooza | `#FFC93C` yellow |
| Homing Heroes Mission | `#34D399` green |
| Elite Media Mentors Guild | `#FB923C` orange |
| Mother Tony's Store | `#F472B6` pink |

### Contrast check (WCAG AA: 4.5:1 for normal text)
| Text on background | Ratio | Result |
|--------------------|-------|--------|
| Ink on page background | 16.26 | ✅ AAA |
| Violet on page background | 7.47 | ✅ AAA |
| Muted on page background | 6.47 | ✅ AA |
| Ink on yellow (buttons) | 11.43 | ✅ AAA |
| White on ink | 17.55 | ✅ AAA |
| Yellow on ink | 11.43 | ✅ AAA |
| White on violet | 8.07 | ✅ AAA |
| Yellow on violet | 5.25 | ✅ AA |
| Ink on programme colours | 6.63 (pink) to 9.13 (green) | ✅ AA or better |
| Ink on cream `#FFF6D6` | 16.22 | ✅ AAA |

Ratios calculated with the WCAG 2 relative-luminance formula.
**Rule:** faint decorative text that would fail (big outlined numbers, the footer wordmark)
is drawn with CSS `::before { content: attr(data-…) }` and hidden from screen readers.

---

## 2. Fonts

| Role | Font | Weights | Why |
|------|------|---------|-----|
| Headings | **Space Grotesk** | 700 | Bold and a little techy, fits the stream theme |
| Body | **DM Sans** | variable (100–1000) | Clean and easy to read on small screens |

- Self-hosted in `assets/fonts` (Latin subset, woff2) and preloaded in `header.php`. No font
  service sees visitors (this is also promised on the privacy page).
- Both are free (SIL Open Font Licence). Fallback: `system-ui, sans-serif`.
- Body 1.0625rem (17px), line-height 1.65. Hero headings use
  `clamp(2.4rem, 8vw, 4.2rem)`; h2 1.65rem.

---

## 3. Shapes and effects

- **Sticker shadows:** a solid offset shadow with no blur, e.g.
  `box-shadow: 4px 4px 0 var(--ch)`, on cards with a 2px ink border. On hover the card moves
  up-left and the shadow grows to 6px.
- **Corners:** cards 1rem, big panels 1.25rem, chips and pills fully round (`999px`).
- **Slight tilts** (1–3°) on posters, labels and stamps for a hand-made feel.
- **Motion:** only `transform` and `opacity` are animated. Everything stops for visitors who
  turn on "reduce motion".
- **Emoji** stand in for icons and photos for now (always `aria-hidden="true"`).

---

## 4. Page patterns

### Night-sky hero (every inner page)
A full-width dark band with twinkling `.stars`, a yellow chip, a two-line heading
(second line in yellow, `.join-glow`) and a picture on the right that matches the page:

| Page | Hero class | Picture |
|------|-----------|---------|
| About | `.about-hero` | Big outlined star and quick facts |
| Programmes | `.guide-hero` | A TV remote with a button per channel |
| Events | `.events-hero` | Two tilted event posters |
| IZAR Connect | `.izar-hero` | Izar as a sun with the family in orbit |
| Contact | `.join-hero` | Stack of "LIVE" stream cards, then the form card |
| Privacy | `.privacy-hero` | A "Privacy Facts" label like on a snack |

Full-width bands use `margin-inline: calc(50% - 50vw); padding-inline: calc(50vw - 50%)`
(never a huge box-shadow, which slowed the page down).

### Reusable pieces
| Piece | Class | Where |
|-------|-------|-------|
| Sticky channel bar that lights up as you scroll | `.channel-bar` | Programmes, Events |
| Programme screen drawn as a little TV | `.tv` | Programmes |
| Fact chips (label + value) | `.fact-chips` | Programmes, Events |
| Tickets and scoreboards | `.ticket-row`, `.scoreboard` | Home, Events |
| Live city clocks (day/night) | `.city[data-zone]` | About, Contact |
| Topic chips on the form | `.topic-chips` | Contact |
| FAQ as a stream chat | `.chat-window` | Contact |
| Email sign-up band | `.loop-band` | Home, Programmes, Events |
| Call-to-action band | `.cta-band` | Bottom of most pages |

### Footer
Ink background with painted (still) stars, a strip in the six programme colours along the
top, Manila and London chips, the email as a yellow pill, link icons, and a giant outlined
"kutitap" wordmark rising from the bottom.

---

## 5. Sitemap

```
Home
├── About Us
├── Programmes
├── Events
├── IZAR Connect
├── Contact Us
└── Your details (privacy, linked from the footer)
```

---

## 6. Wireframe: home page (phone)
```
┌─────────────────────────────┐
│ ✦ Kutitap Collective  [☰]  │  ← ink header
├─────────────────────────────┤
│   KUTITAP  (title screen)   │  ← night sky, big letters
│   Collective                │
├─────────────────────────────┤
│ Welcome + "pass" card       │
│ ~~ ticker of what we do ~~  │
│ ku·ti·tap dictionary card   │
├─────────────────────────────┤
│ Level up: how we help       │
│ Numbers (count up)          │  ← violet band
│ Channels: 6 programmes      │
│ Pick your door: who it's for│
├─────────────────────────────┤
│ Upcoming events (tickets)   │
│ Izar Connect family strip   │
│ Stay in the loop [email]    │
│ Got a spark? (CTA band)     │
├─────────────────────────────┤
│ footer + "kutitap" wordmark │
└─────────────────────────────┘
```

---

## 7. Speed and accessibility rules

- Sections below the first screen use `content-visibility: auto`, so the browser skips them
  until they're near. Add `no-cv` to a section whose shadows or tilts poke outside it, or give
  its grid a little padding instead (`padding: 0 6px 6px 0`).
- Every link or button that stands on its own needs a tap target of at least 24px
  (`.tap-link`).
- Decorative pictures get `aria-hidden="true"`; the real information is always in text nearby.
- Links that leave the site open in a new tab and say so to screen readers.
- Check each change with Lighthouse: Accessibility, Best Practices and SEO should stay at 100.
