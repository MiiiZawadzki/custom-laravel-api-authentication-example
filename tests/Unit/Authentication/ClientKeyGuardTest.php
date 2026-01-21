<?php

namespace Tests\Unit\Authentication;

use App\Services\Authentication\Guards\ClientKeyGuard;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\UserProvider;
use Illuminate\Http\Request;
use PHPUnit\Framework\TestCase;

class ClientKeyGuardTest extends TestCase
{
    private UserProvider $provider;

    private Request $request;

    private string $appSecret = 'super-secret-app';

    private ClientKeyGuard $guard;

    protected function setUp(): void
    {
        parent::setUp();

        $this->provider = $this->createMock(UserProvider::class);
        $this->request = $this->createMock(Request::class);

        $this->guard = new ClientKeyGuard(
            $this->provider,
            $this->appSecret,
            $this->request
        );
    }

    public function test_guard_should_return_user_when_valid_header_is_provided(): void
    {
        $userKey = 'user-123';
        $fullHeader = $this->appSecret.'-'.$userKey;
        $mockUser = $this->createMock(Authenticatable::class);

        $this->request->expects($this->once())
            ->method('header')
            ->with('X-API-KEY')
            ->willReturn($fullHeader);

        $this->provider
            ->expects($this->exactly(2))
            ->method('retrieveByCredentials')
            ->with(['user_key' => $userKey])
            ->willReturn($mockUser);

        $this->provider
            ->expects($this->once())
            ->method('validateCredentials')
            ->willReturn(true);

        $result = $this->guard->user();

        $this->assertSame($mockUser, $result);
        $this->assertTrue($this->guard->check());
    }

    public function test_guard_should_return_null_when_header_is_missing(): void
    {
        $this->request->expects($this->exactly(2))
            ->method('header')
            ->with('X-API-KEY')
            ->willReturn(null);

        $this->assertNull($this->guard->user());
        $this->assertFalse($this->guard->check());
    }

    public function test_guard_should_return_null_when_app_secret_is_invalid(): void
    {
        $this->request
            ->expects($this->once())
            ->method('header')
            ->willReturn('wrong-secret-user-123');

        // Provider nie powinien być w ogóle zapytany, bo sekret się nie zgadza
        $this->provider->expects($this->never())
            ->method('retrieveByCredentials');

        $this->assertNull($this->guard->user());
    }

    public function test_guard_should_validate_credentials_manually(): void
    {
        $userKey = 'user-456';
        $credentials = ['api_key' => $this->appSecret.'-'.$userKey];
        $mockUser = $this->createMock(Authenticatable::class);

        $this->provider->expects($this->once())
            ->method('retrieveByCredentials')
            ->with(['user_key' => $userKey])
            ->willReturn($mockUser);

        $this->provider
            ->expects($this->once())
            ->method('validateCredentials')
            ->willReturn(true);

        $isValid = $this->guard->validate($credentials);

        $this->assertTrue($isValid);
    }

    public function test_guard_should_save_the_user_instance_after_first_call(): void
    {
        $this->request
            ->expects($this->once())
            ->method('header')
            ->willReturn($this->appSecret.'-key');

        $mockUser = $this->createMock(Authenticatable::class);

        $this->provider
            ->expects($this->exactly(2))
            ->method('retrieveByCredentials')
            ->willReturn($mockUser);

        $this->provider
            ->expects($this->once())
            ->method('validateCredentials')
            ->willReturn(true);

        $this->guard->user();
        $result = $this->guard->user();

        $this->assertSame($mockUser, $result);
    }
}
