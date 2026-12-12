<?php

use App\Models\Faq;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the storefront faq page lists questions in an accordion', function () {
    Faq::factory()->create([
        'question' => 'How can I contact support?',
        'answer' => 'Use the contact form on the website.',
        'status' => 'True',
    ]);

    $this->get(route('faq'))
        ->assertOk()
        ->assertSee('FAQ')
        ->assertSee('faqAccordion', false)
        ->assertSee('How can I contact support?')
        ->assertSee('Use the contact form on the website.');
});

test('the header faq link points to the faq page', function () {
    $this->get(route('homepage'))
        ->assertOk()
        ->assertSee(route('faq'), false);
});
