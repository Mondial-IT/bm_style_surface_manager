# 3. GitHub Wiki page (Design & Architecture)


# Surface System Architecture

## Design principle

Surfaces represent **visual planes**, not components.

Elevation is determined by **semantic role**, not DOM structure.

## Resolution flow

1. Drupal identifies semantic context
2. SurfaceResolver looks up a design constant
3. Markup is annotated
4. CSS renders the appearance

No runtime decisions are made.

## Rule precedence

1. Explicit overrides
2. Domain defaults
3. No surface (null)

## Stability guarantees

- Cache-safe
- Refactor-safe
- Theme-agnostic
- Environment-portable

## Anti-patterns

- Styling by selector depth
- Adding surfaces in CSS
- Component-specific surface variants
- Runtime DOM analysis

## Extending the system

New domains may be added by Codex without modifying themes.

Schema versioning allows future evolution without breakage.

# GitHub Wiki page: Theme overrides & validation

## Validation

Surface rule configs are validated on save:
- requires `version` (int)
- allows only surface values `0..4`
- rejects invalid structures

Configs validated:
- `bm_style_surface_manager.surface_rules`
- `bm_style_surface_manager.surface_rules_override.*`

## Theme overrides

Theme overrides are deep-merged into base rules at runtime using semantic keys.
Overrides should remain minimal and intentional.
