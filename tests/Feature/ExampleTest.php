<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * @return array<string, array{string, string}>
     */
    public static function pages(): array
    {
        return [
            'home' => ['/', 'Boş sahifa | Restoran Website'],
            'menu' => ['/menu', 'Menyu | Restoran Website'],
            'team' => ['/team', 'Jamoa | Restoran Website'],
            'contact' => ['/contact', 'Aloqa | Restoran Website'],
        ];
    }

    #[DataProvider('pages')]
    public function test_every_page_renders_with_its_title(string $uri, string $title): void
    {
        $this->get($uri)
            ->assertOk()
            ->assertSee("<title>{$title}</title>", false);
    }

    public function test_the_contact_form_has_labelled_required_fields(): void
    {
        $this->get('/contact')
            ->assertOk()
            ->assertSee('for="contact-name"', false)
            ->assertSee('id="contact-phone" name="phone" type="tel"', false)
            ->assertSee('id="contact-message" name="message"', false)
            ->assertSee('id="contact-success" role="status"', false);
    }

    public function test_an_unknown_page_shows_the_custom_404(): void
    {
        $this->get('/no-such-page')
            ->assertNotFound()
            ->assertSee('Sahifa topilmadi');
    }
}
