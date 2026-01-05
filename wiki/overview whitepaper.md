Below is an **in-depth whitepaper–style article**, written for **theme professionals** who already know traditional theming, but need to understand **why surface-based styling exists, how it differs from older approaches, and how BM Style Surface Manager supports the transition**.

Audience level: **high-school readable**, but conceptually serious.
Tone: explanatory, not promotional.

---

# From Colors to Surfaces

## Rethinking Theme Design in Modern Systems

---

## 1. How theming used to work

For a long time, theming meant **styling components directly**.

You would look at a page and think in terms of:

* backgrounds
* borders
* shadows
* colors

A “card” had:

```css
background: white;
border: 1px solid #ddd;
box-shadow: 0 2px 6px rgba(0,0,0,.1);
```

A sidebar had:

```css
background: #f5f5f5;
```

A form input had:

```css
background: #fff;
border: 1px solid #ccc;
```

This worked reasonably well when:

* sites were small
* designs were static
* there was only one color scheme
* pages rarely changed structure

But over time, cracks appeared.

---

## 2. The problems with traditional styling

### 2.1 Styling by appearance instead of meaning

Old theming asks:

> “What should this look like?”

Modern systems need to ask:

> “What *role* does this play in the interface?”

When styling is based on how something looks today, it breaks when:

* layouts change
* components move
* design direction shifts

The CSS stays, but the meaning is gone.

---

### 2.2 Selector-based fragility

Traditional CSS depends on:

* DOM structure
* class names
* nesting depth

Example:

```css
.main-content .block .form input { … }
```

This is fragile because:

* moving the form breaks styles
* reusing components causes conflicts
* refactoring HTML becomes risky

The theme becomes tightly coupled to markup details.

---

### 2.3 Dark mode made everything worse

Dark mode exposed the biggest flaw.

Hard-coded backgrounds and borders do not translate cleanly:

* white cards become blinding
* shadows invert poorly
* borders lose contrast

Designers had to:

* duplicate rules
* override colors everywhere
* fight specificity wars

Dark mode was not just a new color scheme — it required **a new model**.

---

### 2.4 Inconsistent elevation

Shadows were added ad-hoc:

* a card here
* a dropdown there
* a modal somewhere else

Over time:

* some elements floated too much
* others not enough
* hierarchy became unclear

There was no shared language for “depth”.

---

## 3. The shift: thinking in surfaces instead of colors

Modern design systems introduced a different idea:

> **Interfaces are made of surfaces stacked at different depths.**

Instead of styling components directly, you define **layers**.

Each layer:

* represents a visual plane
* has predictable contrast
* behaves consistently across themes

This is where **surface-based styling** comes from.

---

## 4. What is a surface?

A surface is **not a component**.

A surface is:

* a visual plane
* with a defined depth
* independent of content type

Examples:

* the page background
* a content container
* an interactive control
* a floating overlay

A surface answers:

> “How deep is this element in the interface?”

Not:

> “What color is it?”

---

## 5. Surface levels: a shared language

Most systems converge on a small scale, for example:

| Surface | Meaning              |
| ------- | -------------------- |
| 0       | Page canvas          |
| 1       | Structural sections  |
| 2       | Content containers   |
| 3       | Interactive elements |
| 4       | Overlays             |

This scale is:

* small on purpose
* easy to reason about
* hard to misuse accidentally

Once this language exists, teams can talk about design **precisely**:

* “This block should be surface-2”
* “Inputs should always be surface-3”

No colors involved.

---

## 6. Why this model is better

### 6.1 Themes become token-driven

Themes no longer style individual components.

They style **surface tokens**:

* background color per surface
* border per surface
* shadow per surface

Changing the theme means:

* adjusting tokens
* not rewriting selectors

This is future-proof.

---

### 6.2 Dark mode becomes natural

When surfaces are semantic:

* surface-2 always contrasts with surface-1
* surface-3 always reads as interactive

Light and dark themes simply redefine tokens.

No logic changes.
No duplication.

---

### 6.3 Consistent hierarchy

Because depth is explicit:

* cards feel like cards everywhere
* overlays always float correctly
* interaction states feel predictable

Design consistency becomes systemic, not manual.

---

## 7. The missing piece: how do surfaces get assigned?

This is where many systems fail.

You need:

* consistency
* performance
* clarity of responsibility

Bad approaches include:

* runtime DOM analysis
* selector heuristics
* per-page exceptions
* theme-specific hacks

A good solution must:

* be deterministic
* be cacheable
* survive refactors
* scale across themes

---

## 8. The design choice behind BM Style Surface Manager

BM Style Surface Manager takes a **clear position**:

> **Surface assignment is a design decision, not a runtime decision.**

This leads to several important choices.

---

## 9. Surfaces are design constants

Instead of calculating surfaces on the fly:

* surfaces are defined in configuration
* configuration is versioned
* configuration is reviewed

This matches how modern design systems work.

Design intent is:

* explicit
* documented
* stable

---

## 10. Semantic identity over markup structure

The module assigns surfaces based on **what something is**, not where it appears.

Examples:

* “this is a block”
* “this is a form field”
* “this is a region”
* “this is an overlay”

Markup can change.
Layouts can move.
Surfaces remain correct.

---

## 11. Separation of responsibilities

BM Style Surface Manager enforces a clean separation:

| Role     | Responsibility                  |
| -------- | ------------------------------- |
| Module   | Decides *which* surface applies |
| Theme    | Decides *how* a surface looks   |
| Operator | Decides *why* a surface is used |

This separation prevents:

* CSS hacks
* design drift
* theme lock-in

---

## 12. Why configuration is read-only for operators

This is intentional.

Surface rules are **infrastructure**, not preferences.

By making the UI read-only:

* accidental changes are prevented
* design authority remains clear
* changes are deliberate and traceable

Operators review, not tweak.

---

## 13. Theme overrides as controlled escape hatches

Sometimes a theme genuinely needs a different surface decision.

Instead of:

* rewriting CSS
* breaking global rules

The module allows **theme-specific overrides**:

* small
* explicit
* isolated

This keeps the system flexible without chaos.

---

## 14. Supporting the transition for existing themes

BM Style Surface Manager does not require:

* rewriting all templates
* abandoning existing CSS immediately

It supports gradual adoption:

1. Introduce surfaces
2. Map major structures
3. Move components over time
4. Replace ad-hoc styling with tokens

This makes migration realistic.

---

## 15. What changes for theme professionals

The biggest change is **mental**, not technical.

Old question:

> “What does this component look like?”

New question:

> “What surface does this belong to?”

Once that shift happens:

* CSS becomes simpler
* themes become resilient
* design discussions become clearer

---

## 16. Final thought

Surface-based theming is not a trend.

It is a response to:

* growing complexity
* multi-theme systems
* accessibility needs
* long-lived platforms

BM Style Surface Manager does not invent this idea —
it **operationalizes it** in a way that fits real-world Drupal sites.

The result is not just cleaner CSS.

It is **a shared design language that scales**.
