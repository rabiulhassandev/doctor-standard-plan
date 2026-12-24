@php
    $socialLinks = $settings->socialLinks();
    $whatsApp = $socialLinks['whatsapp']['url'] ?? null;
    unset($socialLinks['whatsapp']);
@endphp
<footer class="home-footer">
    <div class="home-footer-inner">
        <div class="home-footer-main">
            <div class="home-footer-identity">
                <strong>{{ $doctorName }}</strong>
                <p>{{ $profile->text('designation') ?: $settings->text('tagline') }}</p>
            </div>
            <div class="home-footer-contact">
                @if($dialNumber !== '')
                    <a class="home-footer-phone" href="tel:{{ $dialNumber }}"><x-public.icon name="phone" /><span><small>{{ __('site.ref.hotline') }}</small><bdi>{{ $hotline }}</bdi></span></a>
                @else
                    <a class="home-footer-phone" href="{{ route('public.appointment', ['locale' => $locale]) }}">{{ __('site.request_appointment') }}</a>
                @endif
                @if($whatsApp)
                    <a class="home-footer-message" href="{{ $whatsApp }}" target="_blank" rel="noopener noreferrer"><x-public.icon name="whatsapp" /><span><small>WhatsApp</small><bdi>{{ $settings->whatsapp }}</bdi></span></a>
                @elseif($settings->email)
                    <a class="home-footer-message" href="mailto:{{ $settings->email }}"><x-public.icon name="mail" />{{ $settings->email }}</a>
                @endif
            </div>
            @if($socialLinks !== [])
                <div class="reference-footer-social">
                    <strong>{{ __('site.ref.follow_for_health') }}</strong>
                    <div>
                        @foreach($socialLinks as $icon => $link)
                            <a class="reference-social-{{ $icon }}" aria-label="{{ $link['label'] }}" href="{{ $link['url'] }}" target="_blank" rel="noopener noreferrer"><x-public.icon :name="$icon" /></a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
        <div class="home-footer-bottom">
            <p>{{ $settings->text('footer_text') ?: __('site.educational_disclaimer') }}</p>
            <span>© {{ now()->year }} {{ $doctorName }} · <a href="{{ route('public.privacy', ['locale' => $locale]) }}">{{ __('site.privacy') }}</a>
                @if($analyticsAllowed)<button type="button" data-privacy-open>{{ __('site.cookie_preferences') }}</button>@endif
            </span>
        </div>
    </div>
</footer>
