@php
    $cardChamber = $chambers->first();
    $cardAddress = $cardChamber?->text('address') ?: $settings->text('address');
    $cardVenue = $cardChamber?->text('hospital_name') ?: $cardChamber?->text('name');
    $cardPhone = $cardChamber?->serial_phone ?: ($cardChamber?->phone ?: $settings->phone);
    $cardDialNumber = preg_replace('/[^+0-9]/', '', (string) $cardPhone);
    $cardWhatsApp = preg_replace('/\D/', '', (string) $settings->whatsapp);
    $cardHours = $cardChamber?->visitingWindows->groupBy(fn ($window) => $window->starts_at.'-'.$window->ends_at);
    $cardSpecialty = $profile->text('specialty');
    $cardDegrees = preg_split('/\R/', $profile->text('qualifications'), 2);
    $cardDesignation = $profile->text('designation');
    $cardAppointment = route('public.appointment', ['locale' => $locale, ...($cardChamber ? ['chamber' => $cardChamber->id] : [])]).'#appointment-request';
@endphp

<section @class(['home-doctor', 'home-doctor-with-photo' => $profile->image_path]) aria-labelledby="home-doctor-title">
    @if($profile->image_path)
        <div class="home-doctor-photo"><x-public.portrait :profile="$profile" /></div>
    @endif
    <div class="home-doctor-details">
        <h1 id="home-doctor-title">{{ $profile->text('name') ?: __('site.doctor_name') }}</h1>
        @if($cardSpecialty)<p class="home-doctor-specialty">{{ $cardSpecialty }}</p>@endif
        @if($cardDesignation && $cardDesignation !== $cardSpecialty)<p class="home-doctor-designation">{{ $cardDesignation }}</p>@endif
        @if($profile->text('qualifications') || $profile->registration_number || $profile->experience_since)
            <div class="home-doctor-credentials">
                @if($cardDegrees[0])<p class="home-doctor-degrees">{{ $cardDegrees[0] }}</p>@endif
                @if(isset($cardDegrees[1]))<p class="home-doctor-training whitespace-pre-line">{{ $cardDegrees[1] }}</p>@endif
                <p class="home-doctor-credential-meta">
                    @if($profile->registration_number)<span>{{ __('site.registration') }} <bdi>{{ $profile->registration_number }}</bdi></span>@endif
                    @if($profile->experience_since)<span>{{ __('site.ref.practicing_since', ['year' => $profile->experience_since]) }}</span>@endif
                </p>
            </div>
        @endif
        @if($cardVenue || $cardAddress || $cardHours?->isNotEmpty())
            <div class="home-doctor-chamber">
                @if($cardVenue)<p class="home-doctor-venue"><x-public.icon name="pin" />{{ $cardVenue }}</p>@endif
                @if($cardAddress)<p>{{ $cardAddress }}</p>@endif
                @if($cardHours?->isNotEmpty())
                    <ul class="home-doctor-hours">
                        @foreach($cardHours as $windows)
                            @php($window = $windows->first())
                            <li>
                                <span><x-public.icon name="clock" />{{ $windows->map(fn ($entry) => __('site.day_'.$entry->weekday))->unique()->join(', ') }}</span>
                                <span>{{ \Carbon\Carbon::parse($window->starts_at)->format('g:i A') }} – {{ \Carbon\Carbon::parse($window->ends_at)->format('g:i A') }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @endif
        <div class="home-doctor-contact">
            @if($cardDialNumber !== '')<a href="tel:{{ $cardDialNumber }}"><bdi>{{ $cardPhone }}</bdi> ({{ __('site.ref.for_appointments') }})</a>@endif
            @if($cardWhatsApp !== '')
                <a href="https://wa.me/{{ $cardWhatsApp }}" target="_blank" rel="noopener noreferrer"><bdi>{{ $settings->whatsapp }}</bdi> (WhatsApp)</a>
            @else
                <a href="{{ $cardAppointment }}">{{ __('site.request_appointment') }}</a>
            @endif
        </div>
    </div>
</section>
