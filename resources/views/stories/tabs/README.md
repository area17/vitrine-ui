The tabs component renders a list with button to show/hide an active content defined into the slot.
Each component must be defined using the tabs-panel component with the same $name so ids are matching between panels and buttons.

In the example below, the `$tabNames` array will define the label text for each button and the `$contents` Array will define the inner content for each panel.

## Usage

```html
<x-vui-tabs 
    :title="$title" 
    :name="$name" 
    :tabs-names="$tabsNames" 
    :title-level="$titleLevel"
>
    @foreach ($contents as $content)
        <x-vui-tabs-panel :name="$name"
                          :index="$loop->index"
                          :selected="$loop->first">
            {{ $content }}
        </x-vui-tabs-panel>
    @endforeach
</x-vui-tabs>
```

## Prompt example

Copy into your AI assistant, together with the rules in `AI.md` at the root of the `area17/vitrine-ui` package:

> Build a product details section with three tabs "Overview", "Specs" and "Shipping", using `x-vui-tabs` with `x-vui-tabs-panel` for each panel (same `name` on the tabs and every panel, first panel `selected`). Give the section a visible title at heading level 2. Loop over a `$panels` array for the content. Do not hand-write `role="tab"` markup, the component and its `Tabs` behavior handle it.

## Accessibility

The markup and the JS behavior are based on https://www.w3.org/WAI/ARIA/apg/patterns/tabs/examples/tabs-manual/
Hidden panels are not focusable, when selecting a tab the content is getting focused.

You can navigate using keyboard :

`Right Arrow`:
When a tab has focus: Moves focus to the next tab.
If focus is on the last tab, moves focus to the first tab.

`Left Arrow`:
When a tab has focus:
Moves focus to the previous tab.
If focus is on the first tab, moves focus to the last tab.

## CSS Animations

Example of CSS to create animated transitions for the active Tab Panels :

```css
[data-behavior*='Tabs'] {
    --tab-transition-time: 200ms;
}
[data-behavior*='Tabs'][data-tabs-immediate='true'] {
    --tab-transition-time: 0ms;
}
[data-behavior*='Tabs'] [role='tabpanel'] {
    opacity: 1;
    transition: opacity var(--tab-transition-time) ease-in;
}
[data-behavior*='Tabs'] [role='tabpanel'][inert] {
    opacity: 0;
}
```

## Theming

### Config

```json
{
  "base": "container",
  "title": "w-full",
  "tabList": ""
}
```

`title`:
Style of the main tab component title

`tabList`:
Visual styling for the wraper element for the list of tab buttons

### Config for tab panel

```json
{
  "base": ""
}
```

You can also set some default styling for the tab panels wrapper div.
