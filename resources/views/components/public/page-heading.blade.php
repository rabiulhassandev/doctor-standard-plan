@props(['eyebrow', 'title', 'description' => null])

<section {{ $attributes->class(['page-hero', 'public-page-heading']) }}>
    <div @class(['container public-heading-layout', 'public-heading-with-description' => $description])>
        <div class="min-w-0">
            <p class="eyebrow">{{ $eyebrow }}</p>
            <h1>{{ $title }}</h1>
        </div>
        @if($description)<p class="public-heading-description">{{ $description }}</p>@endif
        {{ $slot }}
    </div>
</section>

