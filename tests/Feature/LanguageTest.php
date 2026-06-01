<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LanguageTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_welcome_page_shows_english_when_locale_is_en(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Products');
    }

    public function test_switching_to_french_shows_french_translations(): void
    {
        $response = $this->get(route('lang.switch', 'fr'));

        $response->assertRedirect();

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Produits');
        $response->assertDontSee('>Products<');
    }

    public function test_switching_to_english_shows_english_translations(): void
    {
        $this->get(route('lang.switch', 'fr'));
        $this->get(route('lang.switch', 'en'));

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Products');
    }

    public function test_switching_to_french_shows_french_cart_empty_message(): void
    {
        $this->get(route('lang.switch', 'fr'));

        $response = $this->get(route('cart.index'));

        $response->assertOk();
        $response->assertSee('Votre panier est actuellement vide');
    }
}
