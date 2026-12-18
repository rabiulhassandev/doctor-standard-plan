@php
    $cardChamber = $chambers->first();
    $cardAddress = $cardChamber ? $cardChamber->text('address') : $settings->text('address');
    $cardChamberName = $cardChamber?->text('name');
    $cardHospital = $cardChamber?->text('hospital_name');
    $cardPhone = $cardChamber?->serial_phone ?: ($cardChamber?->phone ?: $settings->phone);
    $cardDialNumber = preg_replace('/[^+0-9]/', '', (string) $cardPhone);
    $cardHours = $cardChamber?->visitingWindows->groupBy(fn ($window) => $window->starts_at.'-'.$window->ends_at);
    $cardSpecialty = $profile->text('specialty');
    $cardDesignation = $profile->text('designation');
    $cardAppointment = route('public.appointment', ['locale' => $locale, ...($cardChamber ? ['chamber' => $cardChamber->id] : [])]).'#appointment-request';
@endphp

<section class="home-doctor" aria-labelledby="home-doctor-title">
    <div @class(['home-doctor-main grid items-center', 'home-doctor-main-with-photo' => $profile->image_path])>
        <div class="home-doctor-identity flex min-w-0 flex-wrap items-center gap-3">
            @if($settings->logo_path)
                <img class="home-doctor-logo" src="{{ route('images.show', ['path' => $settings->logo_path]) }}" alt="{{ $settings->text('site_name') ?: __('site.site_name') }}" width="144" height="44" loading="lazy">
            @else
                <span class="home-doctor-emblem" aria-hidden="true"><x-public.icon name="stethoscope" /></span>
            @endif
            <h2 id="home-doctor-title">{{ $profile->text('name') ?: __('site.doctor_name') }}</h2>
        </div>

        @if($profile->image_path)
            <x-public.portrait :profile="$profile" class="home-doctor-photo" />
        @endif

        <div class="home-doctor-details min-w-0">
            @if($profile->text('qualifications'))
                <p class="home-doctor-degrees whitespace-pre-line">{{ $profile->text('qualifications') }}</p>
            @endif
            @if($cardSpecialty)
                <p class="home-doctor-specialty">{{ $cardSpecialty }}</p>
            @endif
            @if($cardDesignation && $cardDesignation !== $cardSpecialty)
                <p class="home-doctor-designation">{{ $cardDesignation }}</p>
            @endif

            @if($profile->registration_number || $profile->experience_since)
                <div class="home-doctor-credentials flex flex-wrap gap-x-5 gap-y-1">
                    @if($profile->registration_number)
                        <span><x-public.icon name="shield" />{{ __('site.registration') }} <bdi>{{ $profile->registration_number }}</bdi></span>
                    @endif
                    @if($profile->experience_since)
                        <span><x-public.icon name="stethoscope" />{{ __('site.ref.practicing_since', ['year' => $profile->experience_since]) }}</span>
                    @endif
                </div>
            @endif

            <div class="home-doctor-actions flex flex-wrap gap-2">
                <a class="reference-btn reference-btn-primary" href="{{ $cardAppointment }}"><x-public.icon name="calendar" />{{ __('site.request_appointment') }}</a>
                <a class="reference-btn reference-btn-outline" href="{{ route('public.about', ['locale' => $locale]) }}">{{ __('site.more_about') }} <span aria-hidden="true">→</span></a>
            </div>
        </div>

    </div>

    @if($cardChamber || $cardAddress || $cardDialNumber !== '' || $settings->email)
        <div class="home-doctor-contact">
            @if($cardChamber || $cardAddress)
                <div class="home-doctor-contact-block">
                    <span class="home-doctor-contact-icon"><x-public.icon name="pin" /></span>
                    <div class="min-w-0">
                        <h3>{{ __('site.ref.location') }}</h3>
                        @if($cardChamberName)<p class="home-doctor-contact-name">{{ $cardChamberName }}</p>@endif
                        @if($cardHospital && $cardHospital !== $cardChamberName)<p>{{ $cardHospital }}</p>@endif
                        @if($cardAddress)<p>{{ $cardAddress }}</p>@endif
                        @if($cardChamber?->map_url || (! $cardChamber && $settings->map_url))
                            <a class="home-doctor-contact-link" href="{{ $cardChamber?->map_url ?: $settings->map_url }}" target="_blank" rel="noopener noreferrer">{{ __('site.directions') }} <span aria-hidden="true">↗</span></a>
                        @endif
                    </div>
                </div>
            @endif

            @if($cardChamber)
                <div class="home-doctor-contact-block">
                    <span class="home-doctor-contact-icon"><x-public.icon name="clock" /></span>
                    <div class="min-w-0">
                        <h3>{{ __('site.visiting_hours') }}</h3>
                        <ul class="home-doctor-hours grid gap-2">
                            @forelse($cardHours as $windows)
                                @php($window = $windows->first())
                                <li><span>{{ $windows->map(fn ($entry) => __('site.day_'.$entry->weekday))->unique()->join(', ') }}</span><strong>{{ \Carbon\Carbon::parse($window->starts_at)->format('g:i A') }} – {{ \Carbon\Carbon::parse($window->ends_at)->format('g:i A') }}</strong></li>
                            @empty
                                <li>{{ __('site.call_for_hours') }}</li>
                            @endforelse
                        </ul>
                        <a class="home-doctor-contact-link" href="{{ route('public.chambers', ['locale' => $locale]) }}">{{ __('site.all_chambers') }} <span aria-hidden="true">→</span></a>
                    </div>
                </div>
            @endif

            @if($cardDialNumber !== '' || $settings->email)
                <div class="home-doctor-contact-block">
                    <span class="home-doctor-contact-icon"><x-public.icon name="phone" /></span>
                    <div class="min-w-0">
                        <h3>{{ __('site.ref.chamber_contact') }}</h3>
                        @if($cardDialNumber !== '')
                            <a class="home-doctor-phone" href="tel:{{ $cardDialNumber }}"><bdi>{{ $cardPhone }}</bdi></a>
                        @endif
                        @if($settings->email)
                            <a class="home-doctor-email" href="mailto:{{ $settings->email }}"><x-public.icon name="mail" />{{ $settings->email }}</a>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    @endif
</section>
