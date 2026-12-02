Tag components are used to display categorized content labels. They can link off to content using the `href` prop and can be made dismissable by using the `cancellable` prop. The label is defined via the component's slot.

## Usage

```html
<x-vui-tag href="https://example.url" :cancellable="false">
    Label Text
</x-vui-tag>
```

## Prompt example

Copy into your AI assistant, together with the rules in `AI.md` at the root of the `area17/vitrine-ui` package:

> Show the topics of an article as a row of tags. Each tag is an `x-vui-tag` linking to `/topics/{slug}` with the topic name as label. In the search filters, show the active filters as `x-vui-tag` with `:cancellable="true"`. Do not wrap tags in custom `<a>` or `<button>` elements.
