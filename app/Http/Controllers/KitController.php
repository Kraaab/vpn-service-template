<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class KitController extends Controller
{
    public function __invoke(string $section = 'overview'): View
    {
        $groups = [
            '' => [
                'overview' => ['Обзор', 'layout-grid'],
            ],
            'Основы' => [
                'colors' => ['Цвета', 'palette'],
                'type' => ['Типографика', 'type'],
                'icons' => ['Иконки', 'shapes'],
            ],
            'Компоненты' => [
                'buttons' => ['Кнопки', 'mouse-pointer-2'],
                'fields' => ['Поля ввода', 'text-cursor-input'],
                'controls' => ['Переключатели', 'toggle-left'],
                'badges' => ['Бейджи', 'tag'],
                'cards' => ['Карточки', 'panels-top-left'],
                'navigation' => ['Навигация', 'panel-top'],
                'faq' => ['Аккордеон', 'list-collapse'],
                'dialogs' => ['Диалоги', 'app-window'],
            ],
        ];

        $sections = array_merge(...array_values($groups));
        abort_unless(isset($sections[$section]), 404);

        return view('kit.index', compact('groups', 'sections', 'section'));
    }
}
