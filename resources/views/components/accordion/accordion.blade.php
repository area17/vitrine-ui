@if (!$slot->isEmpty())
    @php
        $id = $id ?? Str::uuid();
        $headingId = 'accordionLabel' . $id;
        $accordion_id = 'accordion' . $id;
    @endphp

    <div {{ $attributes->twMerge($ui('accordion')) }}>
        @if ($a11yLabel)
            <x-vui-heading class="sr-only"
                           id="{{ $headingId }}"
                           :level="$headingLevel">
                {{ $a11yLabel }}
            </x-vui-heading>
        @endif

        <ul class="{{ $ui('accordion', 'list') }}"
            data-behavior="Accordion"
            {!! $a11yLabel ? 'aria-labelledby="' . $headingId . '"' : '' !!}
            {!! $exclusive ? 'data-accordion-exclusive="true"' : '' !!}
            {!! $scrollOnOpen ? 'data-accordion-scroll-open="true"' : '' !!}>
            {!! $slot !!}
        </ul>
    </div>
@endif
