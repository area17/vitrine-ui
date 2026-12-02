The only required options for this component are `lat` and `lng` which set the center position of the map.

This component is deliberately left basic to allow it to be easily extended depending on your needs. You can add additional options, markers, and other functionality as needed.

It requires the `GOOGLE_MAPS_API_KEY` and `VITE_GOOGLE_MAPS_API_KEY` env variables.

## Usage

```php
<x-vui-map-google
    :lat="40.7106967"
    :lng="-73.9928989"
/>
```

## Prompt example

Copy into your AI assistant, together with the rules in `AI.md` at the root of the `area17/vitrine-ui` package:

> Add a location section to the contact page with a Google map centered on the office, latitude `48.8566` and longitude `2.3522`, using `x-vui-map-google` with `lat` and `lng`. Mention that the `GOOGLE_MAPS_API_KEY` and `VITE_GOOGLE_MAPS_API_KEY` env variables are required. Add a text version of the address next to the map, because the map alone is not accessible.
