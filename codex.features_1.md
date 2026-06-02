# Feature development — bm style surface manager

Use these instructions under `bm_style_surface_manager` to plan and execute enhancement.

* [x] Feature 1.0 — Surface rules config (top-down scale)
  * Fixed scale mapping: page/html/body=0; regions/header=0, content/sidebar=1, footer=0; blocks=1; views/view_rows=2; fieldsets=2; form wrapper=1; form elements fieldset=2, input/select/textarea/button=4; overlays=4.
  * Ignore support: header blocks/regions ignored by default; `ignore` section allowed in rules.
  * Validated/fallback defaults: if config missing, fallback injects the above defaults and ignore rules.
  * codex: Rules live in `bm_style_surface_manager.surface_rules.yml`; overrides supported; ignore validated.

* [x] Feature 2.0 — Surface resolution & injection
  * Resolver (`surface_resolver`) reads rules and returns integer 0–4 or null (respects ignore).
  * Preprocess hooks add `class="surface"` and `data-surface` to blocks, view rows, form elements, fieldsets/details; demo form also applies attributes explicitly.
  * Templates (`html/page/region`) exist but are not currently wired via hook_theme; surfaces are applied via preprocess.
  * codex: Surfaces are set semantically per domain/key/subkey; no nesting-based increments.

* [x] Feature 3.0 — Ignore rules
  * Rules support `ignore` top-level key (merged via overrides); resolver returns null when ignored.
  * Validator accepts `ignore` and enforces mappings only.
  * Default config ignores header blocks/regions.
  * codex: Use `ignore.{domain}.{key}` or `ignore.{domain}.{key:subkey}` to skip surfaces.

* [x] Feature 4.0 — Surface rules read-only UI with reload
  * Route: `/admin/config/user-interface/surface-manager` (and theme variant path).
  * Shows base, override, resolved YAML (read-only).
  * AJAX “Reload rules from storage” button: loads from sync if present, otherwise module defaults, writes to active config, rebuilds form.
  * codex: Import/save validation blocks invalid structures; reload is scoped to `bm_style_surface_manager.surface_rules`.

* [x] Feature 5.0 — Demo page with nested elements and live color pickers
  * Route: `/admin/config/user-interface/surface-manager/demo`; menu under Config → User Interface and Blue Marloc → Development → Reports.
  * Examples include textfield, checkbox, actions, nested fieldsets; surfaces applied to wrappers and form tag; notes show expected attributes.
  * Color pickers (JS) let users tweak `--surface-1..4` variables live (no persistence).
  * Demo CSS/library for layout and notes.
  * codex: Inspect DOM to verify `surface`/`data-surface`; color tweaks are transient.

* [x] Feature 6.0 — Help/documentation
  * Help topics: introduction and how-to (referencing demo and routes).
  * Module help links to help topics, rules UI, demo, and theme override config key.
  * Default README/wiki not updated here; help topics use existing templates.
  * codex: Update help topics and module help when routes/config change.

* [x] Feature 7.0 - Up to date documentation
  * analyse and update the documentation in the bm_style_surface_manager/wiki directory and the help_topics twigs
  * codex: Updated howto with current default map, ignore rules, reload and demo notes; intro help topic with at-a-glance defaults/ignore/demo; style/technical docs mention current scale and ignore; added current defaults summary to wiki.
