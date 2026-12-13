<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_account_shows_the_signed_in_address_and_marks_the_plan_as_a_demo(): void
    {
        $user = User::factory()->create();

        $this->withoutVite()->actingAs($user)->get('/account')
            ->assertOk()->assertSeeText([$user->email, 'Plus', 'Демоверсия', 'Выйти']);
    }

    public function test_devices_show_the_platform_and_last_activity(): void
    {
        $this->withoutVite()->actingAs(User::factory()->create())->get('/account/devices')
            ->assertOk()->assertSeeText(['Pixel 8', 'macOS', 'Последняя активность', 'Вчера, 18:20', 'Демоверсия']);
    }

    public function test_empty_device_list_has_an_explanation(): void
    {
        config(['demo.devices' => []]);

        $this->withoutVite()->actingAs(User::factory()->create())->get('/account/devices')
            ->assertOk()->assertSeeText('Устройств пока нет.');
    }
}
