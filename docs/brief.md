# Site brief: Kutitap Collective website

> **Draft for the owner to approve.** This brief describes the site as it is built now
> (December 2026). Facts come from Kutitap's own pages and izarconnect.com, but the goals,
> audience and success measures below are our best reading, not the owner's words.
> Anything marked **(to confirm)** needs an answer from the owner before launch.

## 1. Purpose
*Kutitap* means "twinkle" in Tagalog. Kutitap Collective helps **live streamers** grow and
shine, with a crew working from Manila and London. It is registered in the Philippines (SEC)
and in England and Wales (Companies House, no. 15636941), and it is part of the
**Izar Connect** family.

The website should:
- explain who Kutitap is and how it helps streamers
- show Kutitap's six programmes and its events
- explain the joint internship run through the Izar Connect Institute
- make it easy to get in touch: to join, to partner, or just to get updates

## 2. Audience
- **Main:** live streamers (mostly Kumu and similar apps), big or small, who want support
  growing their stream. Mostly on phones.
- **Second:** students looking for a remote internship through Izar Connect.
- **Third:** brands and partners checking whether Kutitap is real and active.
- **Also:** parents or guardians of younger streamers.

## 3. Main actions visitors should take
1. **Apply as a streamer** (contact form, topic "I stream")
2. **Get updates** about events and applications ("Keep me updated", or the email box at the
   bottom of the main pages)
3. **Look at the internship** and apply on Izar Connect
4. **Work with us** as a brand or partner (contact form, topic "I'm a brand")

## 4. Tone
Warm, upbeat and plain. Talk to streamers like a friendly crew member, not a company.
Short sentences, simple English, a little Filipino flavour where it fits (*kutitap*,
*Lakas ng Lima*). Stream words are welcome: channels, live, on air, chat.
Never promise things Kutitap hasn't confirmed (prizes, dates, reply times).

## 5. Pages
| Page | What's on it |
|------|--------------|
| Home (`index.php`) | Title screen, what *kutitap* means, how we help streamers level up, numbers, programmes, who it's for, upcoming events, email sign-up |
| About Us (`about.php`) | Story and timeline, values, Manila and London clocks, the other names Kutitap goes by |
| Programmes (`kutitap-world.php`) | The six programmes as TV "channels", with an "I want to…" picker |
| Events (`events.php`) | Lakas ng Lima (Mobile Legends 5v5 tournament) and Weekend Palooza (the in-person getaway) |
| IZAR Connect (`izar-connect.php`) | The Izar Connect family, the joint internship, tracks, who can apply, how to apply |
| Contact Us (`contact.php`) | Message form, other ways to reach us, quick answers |
| Your details (`privacy.php`) | Plain-language privacy note (linked from the footer and the form) |

Old addresses `services.php` and `initiatives.php` redirect (301) to their new homes.

### The six programmes
| Programme | What it does |
|-----------|--------------|
| Alliance de GTK | Streaming crew (House of GTK on Kumu) |
| Izar Connect Institute | Internships and training, run with Izar Connect |
| Weekend Palooza | Meet other creators off-screen |
| Homing Heroes Mission | Support beyond the screen |
| Elite Media Mentors Guild | Mentoring to get media-ready |
| Mother Tony's Store | Kutitap's online shop (on Shopee) |

## 6. Must-keep content
- The name Kutitap Collective and the gold star (✦)
- Registration details (SEC, Companies House no. 15636941)
- The Izar Connect link and the internship details (re-check on izarconnect.com before launch)
- Contact email
- Individual people's names (winners, hosts, team) are **left out on purpose**

## 7. Success after launch
- Fast and accessible on a phone: Lighthouse Accessibility, Best Practices and SEO at 100,
  Performance 90+ (check on https://pagespeed.web.dev, since local runs are noisy)
- Streamer applications and "keep me updated" sign-ups arrive through the form
- The owner can update programmes and events in one data file
  (`includes/kutitap-data.php`) without touching the page layout

## 8. Open questions for the owner
- Are the programme descriptions, values, timeline dates and quotes right? **(to confirm)**
- Lakas ng Lima: prizes, rules, payout and next season dates **(to confirm)**
- Weekend Palooza: agenda and next date **(to confirm)**
- Formspree form ID, so the form sends from the site instead of opening the visitor's email app
- Should the privacy note be checked by a lawyer?
- Real photos (with permission from the people in them) to use instead of emoji and drawings?
