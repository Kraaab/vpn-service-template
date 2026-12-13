<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_discovery_lists_only_translated_public_pages_with_matching_canonicals(): void
    {
        $this->withoutVite()->get('/robots.txt')->assertOk()->assertSee('Sitemap: '.route('sitemap'));
        $map = $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $xml = simplexml_load_string($map->getContent());
        $urls = [];
        foreach ($xml->url as $entry) {
            $urls[] = (string) $entry->loc;
        }
        $this->assertCount(2 * (1 + count(config('documents')) + count(config('downloads'))), array_unique($urls));
        $titles = $descriptions = [];
        foreach ($urls as $url) {
            $this->assertMatchesRegularExpression('~^https?://[^/]+/(?:privacy|terms|cookies|download/(?:windows|macos|ios|android))?\\?lang=(ru|en)$~', $url);
            $base = explode('?', $url)[0];
            $page = $this->get($url.'&utm_source=test')->assertOk()->assertDontSee('noindex')
                ->assertSee('<link rel="canonical" href="'.$url.'">', false)
                ->assertSee('hreflang="ru" href="'.$base.'?lang=ru"', false)
                ->assertSee('hreflang="en" href="'.$base.'?lang=en"', false)
                ->assertSee('property="og:url" content="'.$url.'"', false);
            $html = $page->getContent();
            if (str_ends_with($url, '?lang=en')) {
                $this->assertDoesNotMatchRegularExpression('/\p{Cyrillic}/u', strip_tags($html), $url);
            }
            $this->assertSame(1, substr_count($html, '<h1'));
            $this->assertSame(1, preg_match('~<title>([^<]+)</title>~', $html, $title));
            $this->assertSame(1, preg_match('~<meta name="description" content="([^"]+)">~', $html, $description));
            $titles[] = $title[1];
            $descriptions[] = $description[1];
        }
        $this->assertCount(count($urls), array_unique($titles));
        $this->assertCount(count($urls), array_unique($descriptions));
    }

    public function test_private_pages_files_and_dialogs_are_excluded(): void
    {
        foreach (['/?auth=login', '/?auth=register', '/?auth=reset', '/missing', '/ui-kit'] as $url) {
            $this->withoutVite()->get($url)->assertSee('noindex')->assertDontSee('rel="canonical"', false);
        }
        $this->get('/download/android/file')->assertHeader('X-Robots-Tag', 'noindex');
        $this->actingAs(User::factory()->create())->get('/account')->assertSee('noindex');
        $this->get('/account/devices')->assertSee('noindex');
    }
}
