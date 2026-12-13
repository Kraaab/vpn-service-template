<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocaleTest extends TestCase
{
    use RefreshDatabase;

    public function test_switch_preserves_page_and_recognizes_only_supported_languages(): void
    {
        $this->withoutVite()->get('/?lang[]=en')->assertOk()->assertSeeText('Ваш интернет.')->assertCookieMissing('locale');
        $this->get('/?lang=en')->assertCookie('locale', 'en')->assertSeeText(['Your internet.', 'Which IP is visible?', 'Without VPN', 'With VPN', 'Create account']);
        $this->withCookie('locale', 'en')->get('/privacy')->assertSeeText('Privacy policy');
        $this->get('/terms?lang=de')->assertSeeText('Terms of service')->assertCookieMissing('locale');
        $this->get('/download/android')->assertSeeText('Download for Android');
        $this->get('/download/ios?lang=ru')->assertCookie('locale', 'ru')->assertSeeText('Скачать для iOS');
    }

    public function test_account_and_validation_messages_use_the_selected_language(): void
    {
        $this->withoutVite()->withCookie('locale', 'en')->post('/register', ['email' => 'invalid'])
            ->assertSessionHasErrors(['email' => 'Enter a valid email address.']);
        $this->actingAs(User::factory()->create())->get('/account')->assertSeeText(['Dashboard', 'Subscription']);
        $this->get('/account/devices')->assertSeeText('Last active');
    }
}
