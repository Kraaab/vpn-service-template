<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_local_home_opens_the_catalog(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/ui-kit');
    }
}
