<?php

namespace Tests\Unit\Authentication;

use App\Services\Authentication\Providers\ConfigUserProvider;
use Illuminate\Auth\GenericUser;
use Illuminate\Contracts\Auth\UserProvider;
use PHPUnit\Framework\TestCase;

class ConfigUserProviderTest extends TestCase
{
    protected UserProvider $provider;

    protected function setUp(): void
    {
        parent::setUp();

        $users = collect([
            'user-1' => ['id' => 1, 'name' => 'Test User 1', 'email' => 'test1@example.com'],
            'user-2' => ['id' => 2, 'name' => 'Test User 2', 'email' => 'test2@example.com'],
        ]);

        $this->provider = new ConfigUserProvider($users);
    }

    public function test_it_can_retrieve_user_by_id()
    {
        $user = $this->provider->retrieveById(1);

        $this->assertInstanceOf(GenericUser::class, $user);
        $this->assertEquals('Test User 1', $user->name);
    }

    public function test_it_returns_null_for_invalid_id()
    {
        $this->assertNull($this->provider->retrieveById(999));
    }

    public function test_it_retrieves_user_by_credentials()
    {
        $user = $this->provider->retrieveByCredentials(['user_key' => 'user-1']);

        $this->assertNotNull($user);
        $this->assertEquals('Test User 1', $user->name);
    }

    public function test_it_validates_correct_credentials()
    {
        $user = $this->provider->retrieveById(2);
        $isValid = $this->provider->validateCredentials($user, ['user_key' => 'user-2']);

        $this->assertTrue($isValid);
    }

    public function test_it_validates_incorrect_credentials()
    {
        $user = $this->provider->retrieveById(1);
        $isValid = $this->provider->validateCredentials($user, ['user_key' => 'user-2']);

        $this->assertFalse($isValid);
    }
}
