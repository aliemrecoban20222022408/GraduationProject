<?php

use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guests are redirected to login when opening the settings page', function () {
    $this->get(route('admin.settings.index'))
        ->assertRedirect(route('login'));
});

test('a user without the admin role cannot open the settings page', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('admin.settings.index'))
        ->assertForbidden();
});

test('an admin sees the setting tabs and the stored general values', function () {
    $admin = settingsAdmin();

    Setting::query()->create([
        'title' => 'Inter GSM Store',
        'keywords' => 'phones, repair',
        'company' => 'Inter GSM Ltd',
        'phone' => '0541 490 77 91',
        'email' => 'intergsm@gmail.com',
    ]);

    $this->actingAs($admin)
        ->get(route('admin.settings.index'))
        ->assertOk()
        ->assertSee('General')
        ->assertSee('Smtp Email')
        ->assertSee('Social Media')
        ->assertSee('About us')
        ->assertSee('Contact Page')
        ->assertSee('References')
        ->assertSee('Inter GSM Store')
        ->assertSee('phones, repair')
        ->assertSee('Inter GSM Ltd')
        ->assertSee('0541 490 77 91')
        ->assertSee('intergsm@gmail.com');
});

test('opening the settings page creates a default setting when none exists', function () {
    $admin = settingsAdmin();

    expect(Setting::query()->count())->toBe(0);

    $this->actingAs($admin)
        ->get(route('admin.settings.index'))
        ->assertOk()
        ->assertSee('Inter GSM')
        ->assertSee('<option value="False" selected>', false);

    expect(Setting::query()->count())->toBe(1)
        ->and(Setting::query()->first()->status)->toBe('False');
});

test('an admin can update the general settings', function () {
    $admin = settingsAdmin();
    $setting = Setting::query()->create(['title' => 'Old title']);

    $this->actingAs($admin)
        ->patch(route('admin.settings.general'), [
            'title' => 'New title',
            'keywords' => 'gsm',
            'description' => 'Phone shop',
            'company' => 'Inter GSM',
            'address' => 'Tahtakale Mah.',
            'phone' => '0541 490 77 91',
            'email' => 'intergsm@gmail.com',
            'status' => 'True',
        ])
        ->assertRedirect(route('admin.settings.index'))
        ->assertSessionHas('tab', 'general');

    $this->assertDatabaseHas('settings', [
        'id' => $setting->id,
        'title' => 'New title',
        'keywords' => 'gsm',
        'description' => 'Phone shop',
        'company' => 'Inter GSM',
        'address' => 'Tahtakale Mah.',
        'phone' => '0541 490 77 91',
        'email' => 'intergsm@gmail.com',
        'status' => 'True',
    ]);
});

test('the general settings require a title and a valid status', function () {
    $admin = settingsAdmin();
    $setting = Setting::query()->create(['title' => 'Old title']);

    $this->actingAs($admin)
        ->patch(route('admin.settings.general'), [
            'title' => '',
            'status' => 'Maybe',
        ])
        ->assertSessionHasErrors(['title', 'status']);

    expect($setting->fresh()->title)->toBe('Old title');
});

test('an admin can update the smtp settings and a blank password keeps the current one', function () {
    $admin = settingsAdmin();
    $setting = Setting::query()->create(['title' => 'Inter GSM']);

    $this->actingAs($admin)
        ->patch(route('admin.settings.smtp'), [
            'smtpserver' => 'smtp.gmail.com',
            'smtpemail' => 'mailer@gmail.com',
            'smtppassword' => 'secret123',
        ])
        ->assertRedirect(route('admin.settings.index'))
        ->assertSessionHas('tab', 'smtp');

    $this->assertDatabaseHas('settings', [
        'id' => $setting->id,
        'smtpserver' => 'smtp.gmail.com',
        'smtpemail' => 'mailer@gmail.com',
        'smtppassword' => 'secret123',
    ]);

    $this->actingAs($admin)
        ->patch(route('admin.settings.smtp'), [
            'smtpserver' => 'smtp.office365.com',
            'smtpemail' => 'mailer@gmail.com',
            'smtppassword' => '',
        ])
        ->assertRedirect(route('admin.settings.index'));

    $this->assertDatabaseHas('settings', [
        'id' => $setting->id,
        'smtpserver' => 'smtp.office365.com',
        'smtppassword' => 'secret123',
    ]);
});

test('the smtp password is never rendered back into the form', function () {
    $admin = settingsAdmin();

    Setting::query()->create([
        'title' => 'Inter GSM',
        'smtppassword' => 'secret123',
    ]);

    $this->actingAs($admin)
        ->get(route('admin.settings.index'))
        ->assertOk()
        ->assertDontSee('secret123');
});

test('an admin can update the social media links', function () {
    $admin = settingsAdmin();
    $setting = Setting::query()->create(['title' => 'Inter GSM']);

    $this->actingAs($admin)
        ->patch(route('admin.settings.social'), [
            'facebook' => 'https://facebook.com/intergsm',
            'twitter' => 'https://twitter.com/intergsm',
            'linkedin' => 'https://linkedin.com/company/intergsm',
            'instagram' => 'https://instagram.com/intergsm',
        ])
        ->assertRedirect(route('admin.settings.index'))
        ->assertSessionHas('tab', 'social');

    $this->assertDatabaseHas('settings', [
        'id' => $setting->id,
        'facebook' => 'https://facebook.com/intergsm',
        'twitter' => 'https://twitter.com/intergsm',
        'linkedin' => 'https://linkedin.com/company/intergsm',
        'instagram' => 'https://instagram.com/intergsm',
    ]);
});

test('the social media links must be valid urls', function () {
    $admin = settingsAdmin();
    Setting::query()->create(['title' => 'Inter GSM']);

    $this->actingAs($admin)
        ->patch(route('admin.settings.social'), [
            'facebook' => 'not a link',
        ])
        ->assertSessionHasErrors('facebook');
});

test('the content tabs render a summernote editor with the stored html', function () {
    $admin = settingsAdmin();

    Setting::query()->create([
        'title' => 'Inter GSM',
        'aboutus' => '<p>About <b>Inter GSM</b></p>',
        'contact' => '<p>Call us</p>',
        'references' => '<p>Our partners</p>',
    ]);

    $this->actingAs($admin)
        ->get(route('admin.settings.index'))
        ->assertOk()
        ->assertSee('class="form-control summernote"', false)
        ->assertSee('summernote-lite.min.js', false)
        ->assertSee('&lt;p&gt;About &lt;b&gt;Inter GSM&lt;/b&gt;&lt;/p&gt;', false)
        ->assertSee('&lt;p&gt;Call us&lt;/p&gt;', false)
        ->assertSee('&lt;p&gt;Our partners&lt;/p&gt;', false);
});

test('an admin can update the about us, contact and references content', function (string $field, string $routeName) {
    $admin = settingsAdmin();
    $setting = Setting::query()->create(['title' => 'Inter GSM']);

    $this->actingAs($admin)
        ->patch(route($routeName), [
            $field => '<p>Updated <b>'.$field.'</b></p>',
        ])
        ->assertRedirect(route('admin.settings.index'))
        ->assertSessionHas('tab', $field);

    expect($setting->fresh()->{$field})->toBe('<p>Updated <b>'.$field.'</b></p>');
})->with([
    'about us' => ['aboutus', 'admin.settings.aboutus'],
    'contact page' => ['contact', 'admin.settings.contact'],
    'references' => ['references', 'admin.settings.references'],
]);

test('the content tabs reject text that is too long for the column', function (string $field, string $routeName, int $tooLong) {
    $admin = settingsAdmin();
    $setting = Setting::query()->create(['title' => 'Inter GSM']);

    $this->actingAs($admin)
        ->patch(route($routeName), [
            $field => str_repeat('a', $tooLong),
        ])
        ->assertSessionHasErrors($field);

    expect($setting->fresh()->{$field})->toBeNull();
})->with([
    'about us' => ['aboutus', 'admin.settings.aboutus', 65001],
    'contact page' => ['contact', 'admin.settings.contact', 65001],
    'references' => ['references', 'admin.settings.references', 5000001],
]);

test('an admin can save a large references payload under the raised limit', function () {
    $admin = settingsAdmin();
    $setting = Setting::query()->create(['title' => 'Inter GSM']);
    $content = '<p>'.str_repeat('logo', 20000).'</p>';

    expect(strlen($content))->toBeGreaterThan(65000);

    $this->actingAs($admin)
        ->patch(route('admin.settings.references'), [
            'references' => $content,
        ])
        ->assertRedirect(route('admin.settings.index'))
        ->assertSessionHas('tab', 'references');

    expect($setting->fresh()->references)->toBe($content);
});

function settingsAdmin(): User
{
    $admin = User::factory()->create();
    $role = Role::query()->firstOrCreate([
        'name' => 'admin',
    ]);
    $admin->roles()->sync([$role->id]);

    return $admin;
}
