<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class KitTest extends TestCase
{
    /** @return array<string,array{string,string}> */
    public static function examples(): array
    {
        return [
            'overview' => ['', 'Библиотека компонентов'],
            'colors' => ['/colors', 'HEX-код'],
            'type' => ['/type', 'Заголовок страницы'],
            'icons' => ['/icons', 'shield-check'],
            'buttons' => ['/buttons', 'Наведение'],
            'fields' => ['/fields', 'С ошибкой'],
            'controls' => ['/controls', 'Автоподключение'],
            'badges' => ['/badges', 'Активна'],
            'cards' => ['/cards', 'Устройств пока нет'],
            'navigation' => ['/navigation', 'Хлебные крошки'],
            'faq' => ['/faq', 'Как войти в аккаунт?'],
            'dialogs' => ['/dialogs', 'Повторите пароль'],
        ];
    }

    #[DataProvider('examples')]
    public function test_each_catalog_page_renders_its_examples(string $path, string $text): void
    {
        $response = $this->withoutVite()->get('/ui-kit'.$path);

        $response->assertOk()->assertSeeText($text);
    }

    public function test_unknown_sections_are_not_rendered(): void
    {
        $this->get('/ui-kit/no-such-section')->assertNotFound();
    }
}
