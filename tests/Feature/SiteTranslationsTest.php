<?php

use App\Models\DoctorProfile;
use App\Models\User;
use App\Services\SiteTranslations;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

beforeEach(function (): void {
    $this->withoutVite();
});

test('only admins can view or save website translations', function (): void {
    $payload = ['key' => 'ref.about', 'values' => ['en' => 'Meet the doctor', 'bn' => 'চিকিৎসকের পরিচয়']];
    $this->get(route('admin.settings.translations.edit'))->assertRedirect(route('login'));
    $this->put(route('admin.settings.translations.update'), $payload)->assertRedirect(route('login'));

    $this->actingAs(User::factory()->create());
    $this->get(route('admin.settings.translations.edit'))->assertForbidden();
    $this->put(route('admin.settings.translations.update'), $payload)->assertForbidden();
    $this->assertDatabaseCount('site_translations', 0);
});

test('admins can find and edit all bilingual text entries from settings', function (): void {
    $this->actingAs(User::factory()->create(['is_admin' => true]));
    $editor = route('admin.settings.translations.edit');
    $this->get(route('admin.settings.edit'))->assertOk()->assertSee($editor);
    $this->get($editor)->assertOk()->assertSeeText(count(app(SiteTranslations::class)->defaults()).' matching text entries');
    $this->get($editor.'?q=ref.about_summary')->assertOk()->assertSee('value="ref.about_summary"', false);
    $this->get($editor.'?q='.urlencode(trans('site.ref.about_summary', [], 'bn')))->assertOk()->assertSee('value="ref.about_summary"', false);

    $search = $editor.'?q=ref.about';
    $this->from($search)->put(route('admin.settings.translations.update'), [
        'key' => 'ref.about',
        'values' => ['en' => 'Meet the doctor', 'bn' => 'চিকিৎসকের পরিচয়'],
    ])->assertRedirect($search)->assertSessionHas('status');

    $this->assertDatabaseHas('site_translations', ['translation_key' => 'ref.about', 'en' => 'Meet the doctor', 'bn' => 'চিকিৎসকের পরিচয়']);
    $this->get($editor.'?customized=1')->assertOk()->assertSeeText('1 matching text entry')->assertSeeText('Meet the doctor');
    $this->get('/en')->assertOk()->assertSeeText('Meet the doctor')->assertSeeText(trans('site.ref.chamber', [], 'en'));
    $this->get('/bn')->assertOk()->assertSeeText('চিকিৎসকের পরিচয়')->assertDontSeeText('Meet the doctor');
    $this->get('/en/about')->assertOk();

    $this->put(route('admin.settings.translations.update'), [
        'key' => 'ref.about', 'values' => ['en' => '', 'bn' => 'চিকিৎসকের পরিচয়'],
    ])->assertSessionHasNoErrors();
    $this->assertDatabaseHas('site_translations', ['translation_key' => 'ref.about', 'en' => null, 'bn' => 'চিকিৎসকের পরিচয়']);
    $this->get('/en')->assertOk()->assertSeeText(trans('site.ref.about', [], 'en'))->assertDontSeeText('Meet the doctor');

    $this->put(route('admin.settings.translations.update'), [
        'key' => 'ref.about', 'values' => ['en' => '', 'bn' => ''],
    ])->assertSessionHasNoErrors();
    $this->assertDatabaseCount('site_translations', 0);
    $this->get('/bn')->assertOk()->assertSeeText(trans('site.ref.about', [], 'bn'))->assertDontSeeText('চিকিৎসকের পরিচয়');
});

test('nested translations preserve sample arrays and placeholder substitution', function (): void {
    DoctorProfile::factory()->create(['id' => 1, 'is_demo' => true]);
    $this->actingAs(User::factory()->create(['is_admin' => true]));
    $endpoint = route('admin.settings.translations.update');
    $this->put($endpoint, [
        'key' => 'ref.discussion_samples.0.title', 'values' => ['en' => 'Updated demo discussion', 'bn' => null],
    ])->assertSessionHasNoErrors();
    $this->put($endpoint, [
        'key' => 'ref.photo_number', 'values' => ['en' => 'Picture :number', 'bn' => null],
    ])->assertSessionHasNoErrors();
    $this->get('/en')->assertOk()
        ->assertSeeText('Updated demo discussion')
        ->assertSeeText(trans('site.ref.discussion_samples.1.title', [], 'en'))
        ->assertSee('viewBox="312 494 176 112"', false)
        ->assertSee('aria-label="Picture 1"', false);
    $this->get('/bn')->assertOk()->assertSeeText(trans('site.ref.discussion_samples.0.title', [], 'bn'));
    $this->assertDatabaseCount('site_translations', 2);
});

test('translation edits validate known keys and preserve required placeholders', function (): void {
    $this->actingAs(User::factory()->create(['is_admin' => true]));
    $endpoint = route('admin.settings.translations.update');

    $this->put($endpoint, ['key' => 'ref.discussion_samples.0.image', 'values' => ['en' => '8', 'bn' => '8']])->assertInvalid('key');
    $this->put($endpoint, ['key' => 'unknown', 'values' => ['en' => 'Text', 'bn' => null]])->assertInvalid('key');
    $this->put($endpoint, ['key' => 'ref.about', 'values' => ['en' => ['invalid'], 'bn' => null]])->assertInvalid('values.en');
    $this->put($endpoint, ['key' => 'ref.photo_number', 'values' => ['en' => 'Missing number', 'bn' => null]])->assertInvalid('values.en');
    $this->assertDatabaseCount('site_translations', 0);
});

test('customized text is rendered as escaped text', function (): void {
    $this->actingAs(User::factory()->create(['is_admin' => true]));
    $this->put(route('admin.settings.translations.update'), [
        'key' => 'ref.about', 'values' => ['en' => '<script>alert(1)</script>', 'bn' => null],
    ])->assertSessionHasNoErrors();
    $this->get('/en')->assertOk()->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)->assertDontSee('<script>alert(1)</script>', false);
});
