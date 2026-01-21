<?php

namespace Tests\Feature\Authentication;

namespace Tests\Feature\Authentication;

use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class CustomAuthenticationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Config::set('clients.app_key', 'app-secret');
        Config::set('clients.users', [
            'user-1' => ['id' => 1, 'name' => 'Test User 1', 'email' => 'test1@example.com'],
            'user-2' => ['id' => 2, 'name' => 'Test User 2', 'email' => 'test2@example.com'],
        ]);
    }

    public function test_api_returns_401_without_header()
    {
        $this->getJson('/api/users')
            ->assertStatus(401);
    }

    public function test_api_returns_200_with_valid_header()
    {
        $this->getJson('/api/users', [
            'X-API-KEY' => 'app-secret-user-1',
        ])
            ->assertStatus(200)
            ->assertJson(['data' => [
                'message' => 'Hello: Test User 1',
                'users' => [
                    [
                        'id' => 1,
                        'name' => 'Test User 1',
                        'email' => 'test1@example.com',
                    ],
                    [
                        'id' => 2,
                        'name' => 'Test User 2',
                        'email' => 'test2@example.com',
                    ],
                ],
            ]]);
    }

    public function test_api_returns_401_with_invalid_app_secret()
    {
        $this->getJson('/api/users', [
            'X-API-KEY' => 'WRONG-SECRET-user-1',
        ])
            ->assertStatus(401);
    }

    public function test_api_returns_200_with_guest_route()
    {
        $this->getJson('/api/public', [
            'X-API-KEY' => 'WRONG-SECRET-user-1',
        ])
            ->assertStatus(200)
            ->assertJson(['data' => [
                'message' => 'Hello Guest!',
            ]]);
    }
}
