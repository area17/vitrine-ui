# Using Vitrine with AI

Paste these rules at the start of your session with an AI assistant, then use the "Prompt example" of each component README.

## Rules

- Build UI only with Vitrine Blade components, prefix `vui`: `<x-vui-button>`, `<x-vui-link>`, `<x-vui-modal>`, `<x-vui-tabs>`. Never write raw `<a>`, `<button>`, dialog or tab markup when a component exists.
- Never hardcode Tailwind classes in views. Visual variants come from props (`variant`, `size`), and the theme JSON in `resources/frontend/theme/components/<name>.json`. To override one instance, use the `ui` prop or the `class` attribute.
- Read the component's README (`resources/views/stories/<name>/README.md`) before using it: props, slots and the accessibility requirements are listed there.
- Behaviors are wired with data attributes (`data-modal-target`, `data-Modal-close-trigger`...). Do not write custom JavaScript for opening, closing, focus or keyboard handling.
- Accessibility is required: accessible names, external links that say "Opens in a new tab", one `h1` in a modal, labelled tab lists.
- Escape output with `{{ }}`. Use `{!! !!}` only for trusted content.
- Only use props and icon names that exist. If unsure, say so instead of guessing.

## Components covered so far

Button, Link, Modal, Tabs. The other components do not have prompt examples yet.
