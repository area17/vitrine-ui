The Icon component is used to render SVG icons within the project. The first time an icon is used, it adds the icon to a sprite, and subsequent uses render the SVG reference inline.

## Usage

```html
<x-vui-icon :name="'icon-name'" :aria-label="'Description of icon'" />
```

## Prompt example

Copy into your AI assistant, together with the rules in `AI.md` at the root of the `area17/vitrine-ui` package:

> Add a row of three contact details (phone, email, address), each with an icon before the text. Use `x-vui-icon` with a `name` from the project's sprite. The icons are decorative, so leave `aria-label` out. One icon-only "Open in maps" control carries the meaning alone, so give it an `aria-label`, and prefer `x-vui-button` with the `icon` prop for it.

## Accessibility

The icons are hidden from screen readers by default as in the majority of use-cases icons are decorative. If the icon is not decorative setting the <code>aria-label</code> attribute will remove <code>aria-hidden</code> and add a label to the icon.

## Theming

You can customize the appearance of icons through the `class` attribute. Additionally, you can configure the path where the icons are stored in your Laravel application by updating 'icons_view_path' key set in [vitrine-ui config](config/vitrine-ui.php)
