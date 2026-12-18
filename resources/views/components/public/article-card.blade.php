@props(['item'])
@php($articleUrl = route('public.article', ['locale' => app()->getLocale(), 'slug' => $item->slug]))
<article {{ $attributes->merge(['class' => 'article-card']) }}>
    <div class="content-card-body">
        <div class="article-card-header">
            <a class="content-image" href="{{ $articleUrl }}" tabindex="-1" aria-hidden="true">
                @if($item->image_path)
                    <img src="{{ route('images.show', ['path' => $item->image_path]) }}" alt="" width="640" height="400" loading="lazy">
                @else
                    <div class="article-art"><x-public.icon name="{{ $item->id % 2 ? 'heart' : 'book' }}" /></div>
                @endif
            </a>
            <div class="content-meta">
                <span>{{ $item->category?->text('title') ?: __('site.health_tips') }}</span>
                @if($item->published_at)<time datetime="{{ $item->published_at->toDateString() }}">{{ $item->published_at->locale(app()->getLocale())->translatedFormat('j M Y') }}</time>@endif
            </div>
        </div>
        <h3><a href="{{ $articleUrl }}">{{ $item->text('title') }}</a></h3>
        @if($item->text('description'))<p>{{ $item->text('description') }}</p>@endif
        <a class="btn btn-secondary public-article-link" href="{{ $articleUrl }}" aria-label="{{ __('site.read_article') }}: {{ $item->text('title') }}">{{ __('site.read_article') }}<x-public.icon name="chevron" /></a>
    </div>
</article>
