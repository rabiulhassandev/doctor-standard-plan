@extends('public.layout')

@section('content')
@php
    $homeRoute = fn (string $page, array $parameters = []) => route('public.'.$page, ['locale' => $locale, ...$parameters]);
    $hasDemoPhotos = $profile->is_demo || $settings->is_demo;
    $slides = collect();
    if ($profile->image_path) {
        $slides->push(['src' => route('images.show', ['path' => $profile->image_path]), 'alt' => $profile->text('name')]);
    }
    foreach ($gallery->where('category', 'professional')->take(3) as $photo) {
        $slides->push(['src' => route('images.show', ['path' => $photo->image_path]), 'alt' => $photo->text('alt_text') ?: $photo->text('title')]);
    }
    if ($slides->isEmpty() && $hasDemoPhotos) {
        foreach ([1, 2, 3] as $scene) {
            $slides->push(['scene' => $scene, 'alt' => __('site.ref.demo_photo')]);
        }
    }
    $slides = $slides->unique(fn ($slide) => $slide['src'] ?? $slide['scene'])->values();
    $clinicPhoto = ['src' => asset('images/practice-demo/clinic-reception.jpg'), 'alt' => __('site.ref.clinic_photo')];
    $clinicVideo = ['video' => asset('images/practice-demo/reception-video.mp4'), 'poster' => asset('images/practice-demo/reception-poster.jpg'), 'alt' => __('site.ref.clinic_video')];
    if ($hasDemoPhotos) {
        $slides = collect([$clinicVideo, $clinicPhoto])->concat($slides->take(2));
    } elseif ($slides->count() < 2) {
        $slides = $slides->concat([$clinicPhoto, $clinicVideo])->take(2);
    }
    if ($settings->home_slider_managed || $managedSlides->isNotEmpty()) {
        $slides = $managedSlides->map->carouselSlide();
    }
    $mapUrl = $chambers->firstWhere('map_url')?->map_url ?: $settings->map_url;
    $noticeChamber = $chambers->first(fn ($chamber) => filled($chamber->text('notice')));
    $notice = $settings->text('home_notice') ?: ($noticeChamber ? $noticeChamber->text('name').' — '.$noticeChamber->text('notice') : __('site.ref.default_notice'));
@endphp

<div class="reference-home-notice" data-home-notice>
    <p data-notice-text>{{ $notice }}</p>
    <marquee hidden aria-hidden="true" data-notice-marquee scrollamount="1" scrolldelay="20" truespeed>{{ $notice }}</marquee>
    <button type="button" hidden class="reference-notice-interaction" data-notice-toggle aria-label="{{ __('site.ref.pause_notice') }}" data-pause-label="{{ __('site.ref.pause_notice') }}" data-resume-label="{{ __('site.ref.resume_notice') }}"></button>
</div>

@if($slides->isNotEmpty() || !$settings->home_slider_managed)
    @include('public.partials.home-carousel', ['slides' => $slides])
@endif

<div class="reference-content">
    <nav class="reference-shortcuts" aria-label="{{ __('site.ref.quick_links') }}">
        <x-public.shortcut :label="__('site.ref.about')" :description="null" icon="person" :href="$homeRoute('about')" />
        <x-public.shortcut :label="__('site.ref.services')" :description="null" icon="stethoscope" tone="cream" :href="$homeRoute('services')" />
        <x-public.shortcut :label="__('site.ref.chamber')" :description="null" icon="hospital" tone="blue" :href="$homeRoute('chambers')" />
        <x-public.shortcut :label="__('site.ref.appointment_guidance')" :description="null" icon="calendar" tone="rose" :href="$homeRoute('appointment')" />
    </nav>
    <nav class="reference-shortcuts reference-contact-shortcuts" aria-label="{{ __('site.get_in_touch') }}">
        @if($settings->whatsapp || $hasDemoPhotos)
            <x-public.shortcut :label="__('site.ref.whatsapp_summary')" :description="null" icon="whatsapp" tone="whatsapp" :href="$settings->whatsapp ? 'https://wa.me/'.preg_replace('/\D/', '', $settings->whatsapp) : null" :external="(bool) $settings->whatsapp" />
        @endif
        @if($settings->facebook_url || $hasDemoPhotos)
            <x-public.shortcut :label="__('site.ref.facebook_summary')" :description="null" icon="facebook" tone="facebook" :href="$settings->facebook_url" :external="(bool) $settings->facebook_url" />
        @endif
        @if($settings->youtube_url || $hasDemoPhotos)
            <x-public.shortcut :label="__('site.ref.youtube_summary')" :description="null" icon="youtube" tone="youtube" :href="$settings->youtube_url" :external="(bool) $settings->youtube_url" />
        @endif
        <x-public.shortcut :label="__('site.ref.location')" :description="null" icon="pin" tone="map" :href="$mapUrl ?: $homeRoute('chambers')" :external="(bool) $mapUrl" />
    </nav>

    @include('public.partials.doctor-visiting-card', ['profile' => $profile, 'settings' => $settings, 'chambers' => $chambers, 'locale' => $locale])

    <section class="home-media-section" aria-labelledby="home-videos">
        <div class="reference-section-heading home-section-heading">
            <h2 id="home-videos">{{ __('site.ref.video_heading') }}</h2>
            <a href="{{ $homeRoute('videos') }}">{{ __('site.all_videos') }} <span aria-hidden="true">→</span></a>
            <nav class="reference-pills" aria-label="{{ __('site.category') }}">
                @if($hasDemoPhotos && $media->isEmpty())
                    <a href="{{ $homeRoute('videos') }}#doctor-discussions">{{ __('site.ref.discussions') }}</a>
                    <a href="{{ $homeRoute('videos') }}#patient-stories">{{ __('site.ref.patient_stories') }}</a>
                @else
                    @foreach($videoCategories->take(2) as $category)
                        <a href="{{ $homeRoute('videos', ['category' => $category->slug]) }}">{{ $category->text('title') }}</a>
                    @endforeach
                @endif
            </nav>
        </div>
        <div class="reference-video-grid home-video-row" tabindex="0" role="region" aria-labelledby="home-videos">
            @forelse($media as $item)
                <x-public.reference-media-card :item="$item" show-category />
            @empty
                @if($hasDemoPhotos)
                    @foreach(__('site.ref.discussion_samples') as $sample)<x-public.reference-media-card :sample="$sample" />@endforeach
                @else
                    <p class="reference-empty">{{ __('site.no_results') }}</p>
                @endif
            @endforelse
        </div>
    </section>

    <section class="home-media-section home-reels-section" aria-labelledby="home-reels">
        <div class="reference-section-heading home-section-heading"><h2 id="home-reels">{{ __('site.ref.home_reels') }}</h2><a href="{{ $homeRoute('reels') }}">{{ __('site.ref.view_all') }} <span aria-hidden="true">→</span></a></div>
        <div class="reference-reel-grid home-reel-row" tabindex="0" role="region" aria-labelledby="home-reels">
            @forelse($reels as $item)
                <x-public.reference-media-card :item="$item" reel />
            @empty
                @if($hasDemoPhotos)
                    @foreach(array_slice(__('site.ref.reel_samples'), 0, 5) as $sample)<x-public.reference-media-card :sample="$sample" reel />@endforeach
                @else
                    <p class="reference-empty">{{ __('site.no_results') }}</p>
                @endif
            @endforelse
        </div>
    </section>

    <section class="home-media-section" aria-labelledby="home-articles">
        <div class="reference-section-heading home-section-heading"><h2 id="home-articles"><x-public.icon name="book" />{{ __('site.ref.recent_articles') }}</h2><a href="{{ $homeRoute('articles') }}">{{ __('site.ref.view_all') }} <span aria-hidden="true">→</span></a></div>
        <div class="home-article-grid grid gap-3 md:grid-cols-3">
            @forelse($articles as $item)
                @php($articleUrl = $homeRoute('article', ['slug' => $item->slug]))
                <article class="home-article-card">
                    <a class="home-article-art" href="{{ $articleUrl }}" tabindex="-1" aria-hidden="true">
                        @if($item->image_path)<img src="{{ route('images.show', ['path' => $item->image_path]) }}" alt="" width="640" height="300" loading="lazy">
                        @else<x-public.icon name="book" />@endif
                    </a>
                    <div class="home-article-copy">
                        <h3><a href="{{ $articleUrl }}">{{ $item->text('title') }}</a></h3>
                        @if($item->text('description'))<p>{{ $item->text('description') }}</p>@endif
                        <div class="home-article-meta">
                            <a href="{{ $articleUrl }}" aria-label="{{ __('site.read_article') }}: {{ $item->text('title') }}">{{ __('site.read_article') }} <span aria-hidden="true">→</span></a>
                            @if($item->published_at)<time datetime="{{ $item->published_at->toDateString() }}">{{ $item->published_at->locale($locale)->translatedFormat('j F Y') }}</time>@endif
                        </div>
                    </div>
                </article>
            @empty
                <p class="reference-empty">{{ __('site.no_results') }}</p>
            @endforelse
        </div>
    </section>

    <section class="home-media-section" aria-labelledby="home-cases">
        <div class="reference-section-heading home-section-heading">
            <h2 id="home-cases"><x-public.icon name="cross" />{{ __('site.ref.case_studies') }}</h2>
            @if($caseCategory && $caseStudies->isNotEmpty())<a href="{{ $homeRoute('articles', ['category' => $caseCategory->slug]) }}">{{ __('site.ref.view_all') }} <span aria-hidden="true">→</span></a>@endif
        </div>
        <div class="home-case-row grid gap-3 md:grid-cols-2" tabindex="0" role="region" aria-labelledby="home-cases">
            @forelse($caseStudies as $item)
                <article class="home-case-card">
                    <h3><a href="{{ $homeRoute('article', ['slug' => $item->slug]) }}">{{ $item->text('title') }}</a></h3>
                    @php($caseSummary = preg_split('/\R/', $item->text('description'), -1, PREG_SPLIT_NO_EMPTY))
                    @if(count($caseSummary) === 3)
                        <dl>
                            @foreach(['problem', 'treatment', 'outcome'] as $index => $field)
                                <dt>{{ __('site.ref.case_'.$field) }}</dt><dd>{{ $caseSummary[$index] }}</dd>
                            @endforeach
                        </dl>
                    @else
                        <p>{{ $item->text('description') }}</p>
                    @endif
                </article>
            @empty
                <p class="reference-empty">{{ __('site.ref.no_cases') }}</p>
            @endforelse
        </div>
        <p class="home-case-note">{{ __('site.ref.case_studies_note') }}</p>
    </section>
</div>
@endsection

