<?php

namespace Tests\Feature;

use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    public function test_landing_page_contains_product_sections_and_access_links(): void
    {
        $response = $this->withoutVite()->get('/');

        $response->assertOk()->assertSeeText(['Войти', 'Создать аккаунт', 'Частые вопросы'])
            ->assertSee('id="devices"', false)->assertDontSee('/ui-kit');
    }

    public function test_footer_documents_have_sections_and_disclose_their_example_status(): void
    {
        $home = $this->withoutVite()->get('/');
        foreach (['/privacy', '/terms', '/cookies'] as $path) {
            $home->assertSee($path);
            $this->get($path.'?lang=en')->assertOk()->assertSeeText('On this page')->assertDontSee(':minutes')->assertSee('href="#section-1"', false);
            $this->withoutVite()->get($path.'?lang=ru')->assertOk()->assertSeeText(['Пример документа', 'На главную']);
        }
    }
}
