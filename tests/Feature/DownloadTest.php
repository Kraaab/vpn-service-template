<?php

namespace Tests\Feature;

use Tests\TestCase;

class DownloadTest extends TestCase
{
    public function test_platform_links_and_demo_files_match(): void
    {
        $home = $this->withoutVite()->get('/');
        foreach (['windows' => 'Windows', 'macos' => 'macOS', 'ios' => 'iOS', 'android' => 'Android'] as $slug => $name) {
            $home->assertViewIs('home')->assertSee("/download/$slug");
            $this->get("/download/$slug")->assertOk()->assertViewIs('home')->assertSeeText("Aurora-VPN-$slug.txt")->assertSeeText("Скачать для $name")->assertSee("/download/$slug/file");
            $this->get("/download/$slug/file")->assertOk()->assertDownload("Aurora-VPN-$slug.txt")
                ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')->assertContent($name);
        }
    }

    public function test_unsupported_platform_is_rejected(): void
    {
        $this->withoutVite()->get('/download/unknown')->assertNotFound();
        $this->get('/download/unknown/file')->assertNotFound();
    }
}
