<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PostTest extends TestCase
{
    use RefreshDatabase;

    public function test_posts_page_renders_without_a_flash_message(): void
    {
        $response = $this->actingAs(User::factory()->create())
            ->get('/posts');

        $response->assertOk();
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Post/Index')
            ->has('posts', 0)
            ->where('flash.message', null));
    }
}
