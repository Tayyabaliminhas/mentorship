<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;

class LoginpageTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the login page loads successfully (200 OK).
     */
    public function test_login_page_loads_successfully(): void
    {
        $response = $this->followingRedirects()->get('/login');
        $response->assertStatus(200);
    }

    /**
     * Test that the login page contains specific DOM elements (like "Sign").
     */
    public function test_login_page_dom_elements_load_successfully(): void
    {
        $response = $this->followingRedirects()->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Sign'); // Adjust this text based on your actual login page content
    }

    /** test */
    public function user_can_login_with_valid_credentials()
    {
        // Arrange: create a user
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password123'), // Make sure password matches
        ]);

        // Act: attempt login
        $response = $this->post('/login', [
            'email' => 'test@example.com',
            'password' => 'password123',
        ]);

        // Assert: check redirection (default is '/home' unless customized)
        $response->assertRedirect('/home'); // adjust if your app redirects elsewhere

        // Assert: user is authenticated
        $this->assertAuthenticatedAs($user);
    }
}
