<?php

use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the homepage route is reachable from the storefront header', function () {
    $this->get(route('homepage'))->assertOk();
});

test('the about us page shows the settings aboutus content', function () {
    Setting::query()->create([
        'title' => 'Inter GSM',
        'aboutus' => '<p>About <b>Inter GSM</b></p>',
    ]);

    $this->get(route('aboutus'))
        ->assertOk()
        ->assertSee('About Us', false)
        ->assertSee('About <b>Inter GSM</b>', false);
});

test('the references page shows the settings references content', function () {
    Setting::query()->create([
        'title' => 'Inter GSM',
        'references' => '<p><img src="logo-one.png" alt="Brand One"></p>',
    ]);

    $this->get(route('references'))
        ->assertOk()
        ->assertSee('References', false)
        ->assertSee('logo-one.png', false)
        ->assertSee('references-logos', false);
});

test('the contact page shows the settings contact content', function () {
    Setting::query()->create([
        'title' => 'Inter GSM',
        'contact' => '<p>Call us at 05418737315</p>',
    ]);

    $this->get(route('contact'))
        ->assertOk()
        ->assertSee('Contact', false)
        ->assertSee('Call us at 05418737315', false);
});

test('the storefront header shows the updated phone and navigation links', function () {
    $this->get(route('homepage'))
        ->assertOk()
        ->assertSee('05418737315', false)
        ->assertSee(route('aboutus'), false)
        ->assertSee(route('references'), false)
        ->assertSee(route('contact'), false)
        ->assertSee('>FAQ<', false);
});
