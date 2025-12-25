# bm_style_surface_manager/README.md

## Theme override layer

A theme can override any portion of the base surface rules by providing a config object:

- `bm_style_surface_manager.surface_rules_override.THEME_NAME`

Example (override only):

```yaml
version: 1
defaults:
  layout:
    region:
      sidebar: 2
overrides:
  block:
    system_branding_block:site_branding: 2
