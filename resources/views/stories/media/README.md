This is a global component to display media UI. It can render an image, a video or a video-background depending on the props (see below) passed to the component.

Each media can have caption attached.

Video is setup with an array containing the video `id` from the video URL, the `type` ( `youtube` or `vimeo` are the only providers supported at the moment), and a boolean for `autoplay`.

Default slot can de used to display any content on top of the media.

The `slotCaption` named slot can be used instead of the `caption` prop to pass html or extra attributes to the `figcaption` element. The wrapper becomes a `figure` when a caption (prop or slot) is present.

```html
<x-vui-media :image="['src' => 'https://placehold.co/600x400.png', 'alt' => 'Sample Alt Text']">
    <x-slot:slotCaption class="f-body-2">Caption with <em>markup</em>.</x-slot:slotCaption>
</x-vui-media>
```

_To display a simple image : please use the dedicated image component instead_

## Usage

```html
<!-- Image with caption -->
<x-vui-media
    :image="[
        'src' => 'https://placehold.co/600x400.png',
        'alt' => 'Sample Alt Text',
    ]"
    caption="Plain text image caption."
    :cover="true"
/>

<!-- Video Background -->
<x-vui-media
    class="aspect-[16/9]"
    :background-video="[
        'sources' => [
            [
                "type" => "video/mp4",
                "src" => "https://ia600106.us.archive.org/25/items/archive-video-files/test.mp4"
            ]
        ],
    ]"
/>

<!-- Video Player with an image -->
<x-vui-media
    :video="[
        'id' => 'CouF-tNHV3g',
        'type' => 'youtube',
        'autoplay' => true,
    ]"
    caption="Plain text video caption."
>
    <x-vui-image :image="[
        'src' => 'https://placehold.co/600x400.png',
        'alt' => 'Sample Alt Text',
    ]" />
</x-vui-media>
```

## Prompt example

Copy into your AI assistant, together with the rules in `AI.md` at the root of the `area17/vitrine-ui` package:

> Build an interview page header: a hero using `x-vui-media` with a background video (`background-video` with an mp4 source), a YouTube interview below it using `x-vui-media` with `video` (`id`, `type` => `youtube`, `autoplay` => false) and a poster `x-vui-image` in the slot, and a photo with a `caption`. Use `slotCaption` when the caption needs markup. Use `x-vui-media` only where there is a caption or video, `x-vui-image` for plain images.

## Accessibility

It will generate figure element if a figcaption is present.

## Theming

### Config

```json
{
    "base": "",
    "cover": {
        "true": "w-full h-full object-cover",
        "false": ""
    },
    "video-wrapper": "group relative h-full cursor-pointer overflow-hidden",
    "image-wrapper": "relative flex h-full overflow-hidden",
    "image": "",
    "video-player": "absolute inset-0 z-30 hidden h-full w-full",
    "video-play-button": "absolute left-1/2 top-1/2 z-10 -translate-x-1/2 -translate-y-1/2 transform",
    "caption": "f-ui-1 mt-12 text-primary lg:mt-16"
}
```

`base`:
Controls the visual style the media wrapper element : this is the element that contains the media (image, video, video-background) and the optional caption element.

`image-wrapper`:
Style of the image parent element.

`image`:
Generic style for images : style is applied on the img tag.

`video-wrapper`:
Controls the style of the main video container : this is the parent of the video player and the video button.

`video-player`:
Set the style for the container where the video iframe (Youtube or Vimeo player) is appended.

`video-play-button`:
Determine the position of the video play button relative to the video's wrapper element.

`caption` :
Set the style of the caption text displaying under the media
