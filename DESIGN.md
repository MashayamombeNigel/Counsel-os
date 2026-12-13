---
name: CounselOS
description: Matter intelligence for small legal teams, presented as a working matter binder.
colors:
  oxblood: "#6e2620"
  oxblood-deep: "#561c17"
  oxblood-soft: "#f3e7e4"
  paper: "#fbfaf6"
  desk: "#ebe7e0"
  index-white: "#ffffff"
  ink: "#16140f"
  muted: "#5c574e"
  rule: "#e2ddd3"
  redline: "#c8102e"
  tab-risk: "#e8a317"
  tab-deadline: "#2b5fb8"
  tab-task: "#277a4d"
  tab-research: "#e07a45"
typography:
  display:
    fontFamily: "Libre Franklin, ui-sans-serif, system-ui, sans-serif"
    fontSize: "clamp(2.6rem, 6vw, 3.75rem)"
    fontWeight: 600
    lineHeight: 1.02
    letterSpacing: "-0.035em"
  headline:
    fontFamily: "Libre Franklin, ui-sans-serif, system-ui, sans-serif"
    fontSize: "3rem"
    fontWeight: 600
    lineHeight: 1.05
    letterSpacing: "-0.03em"
  title:
    fontFamily: "Libre Franklin, ui-sans-serif, system-ui, sans-serif"
    fontSize: "1.25rem"
    fontWeight: 600
    lineHeight: 1.4
    letterSpacing: "-0.01em"
  body:
    fontFamily: "Libre Franklin, ui-sans-serif, system-ui, sans-serif"
    fontSize: "1.125rem"
    fontWeight: 400
    lineHeight: 1.625
  body-sm:
    fontFamily: "Libre Franklin, ui-sans-serif, system-ui, sans-serif"
    fontSize: "0.875rem"
    fontWeight: 400
    lineHeight: 1.43
  label:
    fontFamily: "Libre Franklin, ui-sans-serif, system-ui, sans-serif"
    fontSize: "0.75rem"
    fontWeight: 600
    lineHeight: 1.33
  document:
    fontFamily: "Source Serif 4, Georgia, serif"
    fontSize: "14.5px"
    fontWeight: 400
    lineHeight: 1.5
  wordmark:
    fontFamily: "Libre Franklin, ui-sans-serif, system-ui, sans-serif"
    fontSize: "clamp(3.25rem, 9vw, 6rem)"
    fontWeight: 600
    lineHeight: 1
    letterSpacing: "-0.04em"
  numeral-monument:
    fontFamily: "Libre Franklin, ui-sans-serif, system-ui, sans-serif"
    fontSize: "5.5rem"
    fontWeight: 600
    lineHeight: 0.85
    letterSpacing: "-0.035em"
    fontFeature: "tnum"
rounded:
  none: "0px"
spacing:
  gutter-sm: "20px"
  gutter-md: "32px"
  gutter-lg: "48px"
  column-gap: "48px"
  section-sm: "80px"
  section-lg: "112px"
  container-max: "1440px"
components:
  button-primary:
    backgroundColor: "{colors.index-white}"
    textColor: "{colors.oxblood-deep}"
    typography: "{typography.body}"
    rounded: "{rounded.none}"
    padding: "0 24px"
    height: "48px"
  button-primary-hover:
    backgroundColor: "{colors.paper}"
    textColor: "{colors.oxblood-deep}"
  button-outline:
    backgroundColor: "transparent"
    textColor: "{colors.ink}"
    rounded: "{rounded.none}"
    padding: "0 16px"
    height: "44px"
  exhibit-tab-risk:
    backgroundColor: "{colors.tab-risk}"
    textColor: "{colors.ink}"
    typography: "{typography.label}"
    rounded: "{rounded.none}"
    width: "44px"
  exhibit-tab-deadline:
    backgroundColor: "{colors.tab-deadline}"
    textColor: "{colors.index-white}"
    rounded: "{rounded.none}"
    width: "44px"
  exhibit-tab-task:
    backgroundColor: "{colors.tab-task}"
    textColor: "{colors.index-white}"
    rounded: "{rounded.none}"
    width: "44px"
  exhibit-tab-research:
    backgroundColor: "{colors.tab-research}"
    textColor: "{colors.ink}"
    rounded: "{rounded.none}"
    width: "44px"
  binder-page:
    backgroundColor: "{colors.index-white}"
    textColor: "{colors.ink}"
    rounded: "{rounded.none}"
  nav-bar:
    backgroundColor: "{colors.oxblood-deep}"
    textColor: "{colors.index-white}"
    height: "64px"
---

# Design System: CounselOS

> **Scope.** This system covers the public marketing surface only: `resources/views/welcome.blade.php`, `resources/views/partials/landing/*`, and `resources/js/landing.js`. The authenticated app (`resources/views/layouts/app.blade.php`) and the Filament admin still run an older indigo/Inter system (the Material-style `primary`, `secondary`, `surface-*`, `brand-*` tokens and the Inter/Plus Jakarta Sans families in `tailwind.config.js`). That app has **not** adopted this system yet; do not read those legacy tokens as part of it, and do not mix the two on one screen.

## Overview

**Creative North Star: "The Matter Binder"**

The surface is a working legal binder laid open on a desk: an oxblood pressboard cover, a white index-stock page carrying a real lease, and four coloured exhibit tabs protruding from the page's fore-edge. Nothing here is decoration about law; every visual device is a filing device. Clause references (§12, Doc 1), dated log lines and hairline rules are the only ornament, and they all carry information.

Color is committed rather than accented. Oxblood fields take large, whole bands of the page (the hero cover, the closing call to action, the nav and footer) and alternate with warm paper and white index stock. The four tab colours are a closed categorical set that means one thing each (risks, deadlines, tasks, research) wherever they appear. Red is reserved for redline: the marking of a clause and the leader that ties it to its finding.

Type is one interface family, Libre Franklin, doing all hierarchy by scale and weight, with tight negative tracking at display sizes. Only the document itself sets in Source Serif 4. Form is square-cornered and flat, with one soft ambient shadow lifting the binder page off the desk. Motion is short and purposeful: a log that prints itself, a page that slides from under the cover, a highlight that sweeps across the active clause, a leader line that draws to the finding.

**Key Characteristics:**
- Oxblood pressboard bands alternating with paper and white index stock
- Four-colour exhibit-tab code, used only for the four finding categories
- Redline red marks source clauses and nothing else
- Libre Franklin for every interface word; Source Serif 4 only for legal document text
- Square corners everywhere; hairline `rule` borders and 1–2px ink top rules structure content
- References and dates (tabular numerals) as the only ornament
- Motion short (160–700ms), ease-out, fully reduced under `prefers-reduced-motion`

## Colors

A committed oxblood-and-paper palette with a closed four-colour tab code and a single red for redline.

### Primary
- **Pressboard Oxblood** (`oxblood`): the cover. Fills the hero's left column and the closing CTA band, numbers the workflow steps, sets the page `accent-color` and the text-selection background.
- **Binding Oxblood** (`oxblood-deep`): the spine. Sticky nav, footer, `theme-color`, and the text colour of white primary buttons.
- **Oxblood Wash** (`oxblood-soft`): defined in the config as the tint of oxblood for quiet fills; not yet used on the landing surface. Keep it for that role rather than introducing a new tint.

### Secondary (the exhibit tabs)
- **Risk Amber** (`tab-risk`): Risks tab, the risks index marker, and the Medium-severity square. Ink text on it.
- **Deadline Blue** (`tab-deadline`): Deadlines tab, the deadlines index marker, the monumental deadline date. White text on it.
- **Task Green** (`tab-task`): Tasks tab and index marker. White text on it.
- **Research Orange** (`tab-research`): Research tab and index marker. Ink text on it.

### Tertiary
- **Redline** (`redline`): the reviewer's red pen. Active clause numbers, the clause highlight (redline at 9% alpha, swept in), the clause-to-finding leader line and its end dots, High severity and High priority labels.

### Neutral
- **Index White** (`index-white`): the binder page, the findings index band, selected finding cards, primary buttons on oxblood.
- **Paper** (`paper`): page body background and button hover on oxblood; at 60% it tints the binder's margin column.
- **Desk** (`desk`): the surface the open binder lies on, behind the hero page only.
- **Ink** (`ink`): all body text on light grounds; 2px and 1px top rules that open lists and steps.
- **Muted Graphite** (`muted`): secondary text, metadata, clause numbers at rest, Low severity.
- **Hairline** (`rule`): every divider and border on light grounds.
- On oxblood, text steps down by white alpha (90 / 85 / 80 / 75 / 60%) and dividers use white at 10–20%.

### Named Rules
**The Tab Code Rule.** The four tab colours mean risks, deadlines, tasks and research, in that fixed pairing, and are used for nothing else: no tab colour as a generic accent, button, or illustration fill.

**The Red Pen Rule.** Redline marks a source clause, its link to a finding, or a High rating. It is never a brand colour, a button, or an error-state stand-in for oxblood.

**The Pressboard Rule.** Oxblood appears as whole bands (a column, a full-width section, the nav), not as small accents scattered on paper. Inside an oxblood band the only button is white.

## Typography

**Display Font:** Libre Franklin (with ui-sans-serif, system-ui)
**Body Font:** Libre Franklin
**Document Font:** Source Serif 4 (with Georgia), loaded at optical sizes 8–60

**Character:** A sober American grotesque carries the whole interface voice through weight and scale alone; the serif appears only where a real legal document is being shown, so the switch in face signals "this is the source text".

### Hierarchy
- **Display** (600, 2.6rem rising to 3.75rem at xl, line-height 1.02, -0.035em): the hero H1 and the closing CTA headline, balanced, capped near 12ch.
- **Headline** (600, 2.25rem rising to 3rem, line-height 1.05, -0.03em): section H2s. The quiet technical band steps down one size (1.875–2.25rem).
- **Title** (600, 1.125–1.25rem, -0.01em): workflow step and index-row headings.
- **Body** (400, 1.125rem, line-height ~1.6): section intros in `muted`, capped at 38–52ch. Running body is 16px; margin findings 14px.
- **Label** (500–600, 12–14px): metadata, severity, clause references, log dates. Numbers always use tabular figures.
- **Document** (Source Serif 4, 400/600, 14.5px, line-height 1.5): lease text only, with Franklin 12px semibold `§n` markers inline.
- **Monumental numeral** (600, 5.5rem, line-height 0.85, -0.035em, tabular): the single focal date in the Deadlines tab, in Deadline Blue.
- **Wordmark** (600, 3.25rem rising to 6rem at lg, line-height 1, -0.04em): the system name on the splash cover only, revealed letter by letter.

### Named Rules
**The Source Face Rule.** Source Serif 4 sets legal document text and nothing else. Headlines, UI and marketing copy are always Libre Franklin.

**The Docket Numerals Rule.** Dates, clause numbers, amounts and step numbers use tabular figures (`tabular-nums`) so they align like a docket.

## Layout

A 12-column grid inside a 1440px container, with horizontal gutters of 20px (mobile), 32px (sm) and 48px (lg) and 48px column gaps. Sections breathe at 80px vertical padding, 112px at lg. Content blocks follow a recurring asymmetric split: a 4–5 column heading block on the left, a 6–7 column list or object starting at column 6–8 on the right, so headings and their evidence sit side by side rather than stacked and centred.

The hero is a full-viewport split (`100svh` minus the 64px nav): a 5/12 oxblood cover and a 7/12 desk carrying the binder page (max 880px). On desktop the tabs hang off the page's right edge, set vertically; below 1024px they move to the page's top edge as a horizontal row, the findings margin stacks above the lease, and the lease collapses to the linked clause with a "show all" toggle. Lists use rows divided by hairlines, opened by a 1px or 2px ink top rule. Sticky section headings (top 7rem) keep the left heading in view beside long lists.

## Elevation & Depth

Flat by default. Depth comes from tonal stacking (desk under white page, paper under white index band, oxblood bands against paper) and hairline borders, not shadows.

### Shadow Vocabulary
- **Page lift** (`box-shadow: 0 18px 40px -12px rgba(22,20,15,0.25)`): only the open binder page, lifting it off the desk.
- **Hairline ring** (`box-shadow: 0 0 0 1px #e2ddd3`, optionally with `0 1px 0 #e2ddd3`): a selected finding card or the task card, drawing a rule-coloured edge without changing layout.

### Named Rules
**The One Sheet Rule.** Only the binder page casts a shadow. Everything else is flat and separated by rules or tone.

## Shapes

Square corners throughout: buttons, tabs, cards, inputs, severity markers (1.5×1.5 squares) and the task checkbox are all 0px radius. Structure is drawn with lines: hairline `rule` borders, ink top rules opening each list, and short 40×6px tab-colour bars sitting on an index row's top edge like a protruding tab. The leader line is a 1.25px elbow path with 2.5px round dots at each end, the only curved geometry in the system.

## Components

### Buttons
Plain, rectangular, confident.
- **Shape:** square (0px).
- **Primary:** white on oxblood, `oxblood-deep` text, 600 weight, 48px tall with 24px side padding (40px tall in the nav); an optional 16px inline arrow follows the label.
- **Hover / Active:** hover shifts the fill to `paper`; press scales to 0.97 over 160ms ease-out (disabled under reduced motion). Focus is a 2px `currentColor` outline offset 3px.
- **Outline:** on light grounds, transparent with an `ink` 25% border that darkens to full `ink` on hover, 44px tall.
- **Text link:** on oxblood, white 85% with a white 30% underline offset 6px that strengthens on hover.

### Exhibit Tabs (signature)
Four coloured tabs (44px wide, vertical-rl text, 13px semibold) protruding from the binder page's fore-edge, stacked with 6px gaps. The active tab sits flush; inactive tabs retract 6px toward the page and dim (brightness 0.92, saturation 0.85). Full ARIA tablist with arrow-key navigation. On mobile they become a top-edge row of equal-width 40px tabs, inactive ones dropping 4px.

### Binder Page and Redline Leader (signature)
A white sheet with a `rule` border and the page-lift shadow: a header row (file name, provenance in `muted`), a two-column body (lease in Source Serif 4 | 300px findings margin on 60% paper), and a footer carrying the AI disclaimer. Choosing a finding sweeps a 9% redline highlight across its source clause (450ms), turns the `§n` marker red, and draws an elbow leader from the clause's edge to the finding (420ms, dots popping in at the ends). Switching tabs re-points the redline to that tab's selected clause.

### Splash Cover
The binder's closed cover, shown once per browser session before the landing page and only when JavaScript runs (an inline head script sets `html.splash-active` before first paint). A full-viewport `ox` field holds, centred: the white mark (wiped in from the bottom), the Wordmark (each letter rising out of a mask, 34ms apart), a 1px white/40 rule drawn from the centre, a one-line tagline in white/80, and one white CTA, "Open the binder", with an `ox` arrow chip. The four exhibit-tab colours peek from the right edge. Enter or Escape also opens it, and focus lands on the CTA.

Opening is the transition into the page, not a dismissal: content fades in 180ms, then on desktop at the top of the page the cover's clip-path folds right-to-left until it covers exactly the hero's 5/12 cover column (`inset(0 58.3333% 0 0)`, 700ms `--ease-in-out`) and crossfades into the hero's own text. Elsewhere it lifts away upward. The hero's log and page entrance are paused until the cover opens. Reduced motion: no entrance animation, and opening is a 200ms fade.

### Cards / Containers
- **Corner Style:** square.
- **Background:** white on paper/desk.
- **Shadow Strategy:** hairline ring only (see Elevation); the binder page alone gets the lift.
- **Internal Padding:** 12–16px for finding and task cards.
- Expanding detail (a risk's reason) opens in place by animating grid rows over 200ms.

### Index Rows
A definition list ruled by hairlines and opened by an ink top rule: title (Title style) in a fixed 10–16rem column beside a `muted` description. A tab-colour bar marks rows that belong to a finding category.

### Processing Log
A dated two-column list (3.5rem tabular date | entry) in 14px. In the hero it prints line by line (320ms each, 140ms stagger) on oxblood; in the workflow steps it repeats the matching entry as a citation.

### Navigation
Sticky 64px `oxblood-deep` bar: white logo mark and semibold wordmark, three 14px links in white 75% that go full white on hover, a text "Sign in" and a white primary button. Below md it collapses to a 44px menu toggle revealing a ruled list (white 10% dividers) and two 48px buttons, entering with a 200ms fade-and-drop.

### Credentials Field
On oxblood: a bordered (white 20%) block on black 10%, rows split by white 15% dividers, label | value | "Copy" ghost button that confirms "Copied" in place.

## Do's and Don'ts

### Do:
- **Do** fill whole regions with `oxblood` / `oxblood-deep` and put a single white primary button inside them.
- **Do** keep the four tab colours locked to risks, deadlines, tasks and research.
- **Do** show real product content (the seeded Riverside matter) and cite its clause references and dates as the only ornament.
- **Do** set every interface word in Libre Franklin and reserve Source Serif 4 for document text.
- **Do** use tabular numerals for dates, amounts and clause numbers.
- **Do** keep corners at 0px and draw structure with `rule` hairlines and ink top rules.
- **Do** keep motion between 160ms and 700ms on `cubic-bezier(0.23, 1, 0.32, 1)`, and provide the reduced-motion fallback for every animation.
- **Do** keep the AI not-legal-advice disclaimer visible on any surface that shows findings.

### Don't:
- **Don't** round corners or introduce pill shapes.
- **Don't** use `redline` as a brand or button colour; it marks clauses, links and High ratings only.
- **Don't** shadow anything but the binder page.
- **Don't** pull in the legacy indigo/Inter tokens (`primary`, `secondary`, `surface-*`, `brand-*`, Inter, Plus Jakarta Sans) on this surface.
- **Don't** use icon fonts; icons are small inline stroke SVGs (1.75 stroke) such as the arrow.
- **Don't** add invented testimonials, customer logos or usage numbers to fill space.
