<?php

namespace Tests\Feature;

use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_home_page_shows_a_post_card_with_a_short_excerpt(): void
    {
        Post::factory()->create([
            'title' => 'Sample post',
            'body' => str_repeat('A', 200),
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSeeText('Sample post');
        $response->assertSeeText(str_repeat('A', 147).'...');
        $response->assertDontSeeText(str_repeat('A', 200));
    }
}
