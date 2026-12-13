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

    public function test_both_footer_documents_disclose_their_example_status(): void
    {
        foreach (['/privacy', '/terms'] as $path) {
            $this->withoutVite()->get($path)->assertOk()->assertSeeText(['Пример документа', 'На главную']);
        }
    }
}
