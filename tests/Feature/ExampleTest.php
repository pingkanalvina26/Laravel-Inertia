<?php

namespace Tests\Feature;

use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * Memastikan halaman utama dapat dibuka dengan sukses.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $this->artisan('migrate');

        $response = $this->get('/');

        $response->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('LandingPage'));
    }

    public function test_login_page_returns_a_successful_response(): void
    {
        $this->artisan('migrate');

        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_login_accepts_any_email_and_password(): void
    {
        $this->artisan('migrate');

        $response = $this->from('/login')->post('/login', [
            'email' => 'random@example.com',
            'password' => 'ngasal',
        ]);

        $response->assertRedirect('/posts');
    }
}
