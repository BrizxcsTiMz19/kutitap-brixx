# Style guide: kutitap-brixx

> Based on the **example** brief in `docs/brief.md`. Change it if the real brief differs.

Idea: *kutitap* means "twinkle", so the look is a **night sky with a gold star**: deep
blue, warm gold and a soft cream background. Friendly, not corporate.

---

## 1. Colour palette

| Name | Hex | Use |
|------|-----|-----|
| Night blue (primary) | `#1E3A8A` | Header, footer, headings, links, main buttons |
| Star gold (accent) | `#F5B700` | Button background, highlights, star icon. **Never as text on cream** |
| Teal (secondary) | `#0F766E` | Second buttons, tags such as "Upcoming", hover states |
| Cream (background) | `#FFFBF2` | Page background |
| Ink (text) | `#1F2937` | Body text |
| Grey (muted text) | `#4B5563` | Dates, captions, small notes |

### Contrast check (WCAG AA needs 4.5:1 for normal text)

| Text on background | Ratio | Result |
|--------------------|-------|--------|
| Ink `#1F2937` on Cream | 14.21 | ✅ AAA |
| Night blue on Cream | 10.03 | ✅ AAA |
| Grey `#4B5563` on Cream | 7.32 | ✅ AAA |
| Teal on Cream | 5.30 | ✅ AA |
| White on Night blue | 10.36 | ✅ AAA |
| Star gold on Night blue | 5.75 | ✅ AA |
| Ink on Star gold (buttons) | 8.15 | ✅ AAA |
| White on Teal | 5.47 | ✅ AA |

Ratios calculated with the WCAG 2 relative-luminance formula.

### CSS variables (for Hour 3)
```css
:root {
  --color-primary: #1E3A8A;
  --color-accent:  #F5B700;
  --color-secondary: #0F766E;
  --color-bg:      #FFFBF2;
  --color-text:    #1F2937;
  --color-muted:   #4B5563;
}
```

---

## 2. Fonts

| Role | Font | Weights | Why |
|------|------|---------|-----|
| Headings | **Poppins** | 600 | Round and friendly, easy to read on small screens |
| Body | **Nunito Sans** | 400, 700 | Soft and very readable at small sizes |

- Self-hosted in `assets/fonts` (Latin subset, woff2) and preloaded in `header.php`. Loading them from Google Fonts made the text re-layout after the page appeared, which cost about 0.2–0.5 s of blocking time on the About page.
- Fallback: `system-ui, sans-serif`, so text still shows if fonts fail to load.
- Sizes: body 1rem (16px), line-height 1.6; h1 2rem on phone → 2.75rem on desktop; h2 1.5rem → 2rem.

---

## 3. Sitemap

```
Home
├── About
├── Workshops
├── News
└── Contact
```
Five pages: few enough for one owner to keep updated.

---

## 4. Wireframes

### Home page (phone first)
```
┌─────────────────────────────┐
│ ★ kutitap            [☰]   │  ← header (night blue), menu button on phone
├─────────────────────────────┤
│                             │
│  Learn. Create. Shine.      │  ← h1
│  Free coding & digital art  │
│  workshops for young people │
│                             │
│  [ Join a workshop ]  gold  │  ← main action
│  [ Volunteer ]      outline │
│                             │
├─────────────────────────────┤
│  What we do                 │
│  ┌───────┐┌───────┐┌──────┐ │  ← 3 cards (stack on phone,
│  │ Code  ││ Art   ││ PC   │ │     side by side on desktop)
│  │ icon  ││ icon  ││basics│ │
│  └───────┘└───────┘└──────┘ │
├─────────────────────────────┤
│  Latest news                │
│  • Dec 2026 – Title …       │  ← 3 newest items from data/news.json
│  • Nov 2026 – Title …       │
│  • Oct 2026 – Title …       │
│  [ See all news → ]         │
├─────────────────────────────┤
│  Want to help? Volunteer →  │  ← call-to-action band (teal)
├─────────────────────────────┤
│ © 2026 kutitap · FB · email │  ← footer (night blue)
└─────────────────────────────┘
```

### Inner page: Workshops
```
┌─────────────────────────────┐
│ ★ kutitap            [☰]   │
├─────────────────────────────┤
│  Workshops                  │  ← page title
│  Short intro sentence.      │
├─────────────────────────────┤
│  ┌───────────────────────┐  │
│  │ [Upcoming] teal tag   │  │
│  │ Intro to HTML & CSS   │  │  ← one card per workshop
│  │ Sat 12 Dec · 1–4 pm   │  │
│  │ Who: ages 13+, no exp │  │
│  │ [ Sign up ]           │  │  → goes to contact.php
│  └───────────────────────┘  │
│  ┌───────────────────────┐  │
│  │ Digital art basics …  │  │
│  └───────────────────────┘  │
├─────────────────────────────┤
│ footer                      │
└─────────────────────────────┘
```

---

## 5. Content plan

| Page | Content we have | Claude drafts as placeholder (owner approves) |
|------|-----------------|-----------------------------------------------|
| Home | Name, tagline idea | Intro text, "What we do" cards |
| About | — | Story, mission, team section |
| Workshops | Workshop types (from brief) | Descriptions, sample dates |
| News | — | 3 sample news items in `data/news.json` |
| Contact | — | Form labels, intro sentence, placeholder email |
| Images | — | Placeholder images until real photos (with permission) arrive |

Mark all placeholder text clearly, e.g. with `<!-- PLACEHOLDER -->` comments, so it's easy to find and replace.
