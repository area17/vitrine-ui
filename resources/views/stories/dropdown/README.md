The Dropdown component provides a flexible way to present a list of selectable options.

Each dropdown item can be a simple text link or a more complex HTML structure, depending on your needs.

## Usage

```html
<x-vui-dropdown
    :heading-level="3"
    aria-label="Select an option"
    label="Options"
/>
```

## Prompt example

Copy into your AI assistant, together with the rules in `AI.md` at the root of the `area17/vitrine-ui` package:

> Add a "Sort by" dropdown to the listing page with the options "Newest", "Oldest" and "A-Z", each one a link to the same page with a `sort` query parameter. Use `x-vui-dropdown` with a `label` and an `aria-label`, and a `heading-level` that fits the page. Do not write custom keyboard handling, the component already supports arrows, Tab and Escape.

## Accessibility

The component includes ARIA attributes like aria-label and supports keyboard navigation through arrow keys, Tab, and Escape.

## Theming

### Config

```json
{
    "base": "relative group",
    "trigger": "flex text-primary border p-12 w-full f-body-1 justify-between",
    "icon": "group-data-[is-open]:rotate-180 transition",
    "icon-name": "chevron-down-24",
    "list": "absolute z-10 bg-white border rounded-sm shadow-lg w-full mt-4 hidden group-data-[is-open]:block"
}
```
