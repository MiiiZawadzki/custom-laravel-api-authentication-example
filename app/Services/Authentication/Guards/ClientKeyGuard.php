<?php

namespace App\Services\Authentication\Guards;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\Guard;
use Illuminate\Contracts\Auth\UserProvider;
use Illuminate\Http\Request;

class ClientKeyGuard implements Guard
{
    public function __construct(
        protected readonly UserProvider $provider,
        protected readonly string $appSecret,
        protected readonly Request $request,
        protected ?Authenticatable $user = null,
    ) {}

    /**
     * Determine if the current user is authenticated.
     */
    public function check(): bool
    {
        return ! is_null($this->user());
    }

    /**
     * Determine if the current user is a guest.
     */
    public function guest(): bool
    {
        return ! $this->check();
    }

    /**
     * Get the currently authenticated user.
     */
    public function user(): ?Authenticatable
    {
        if ($this->user !== null) {
            return $this->user;
        }

        $header = $this->request->header('X-API-KEY');

        if ($header && $this->validate(['api_key' => $header])) {
            $userKey = substr($header, strlen($this->appSecret) + 1);

            return $this->user = $this->provider->retrieveByCredentials(['user_key' => $userKey]);
        }

        return null;
    }

    /**
     * Get the ID for the currently authenticated user.
     */
    public function id(): int|string|null
    {
        return $this->user() ? $this->user()->getAuthIdentifier() : null;
    }

    /**
     * Validate a user's credentials.
     */
    public function validate(array $credentials = []): bool
    {
        if (empty($credentials['api_key'])) {
            return false;
        }

        $key = $credentials['api_key'];

        if (! str_starts_with($key, $this->appSecret.'-')) {
            return false;
        }

        $userKey = substr($key, strlen($this->appSecret) + 1);

        $credentialsForProvider = ['user_key' => $userKey];

        $user = $this->provider->retrieveByCredentials($credentialsForProvider);

        return $user && $this->provider->validateCredentials($user, $credentialsForProvider);
    }

    /**
     * Determine if the guard has a user instance.
     */
    public function hasUser(): bool
    {
        return ! is_null($this->user());
    }

    /**
     * Set the current user.
     *
     * @return $this
     */
    public function setUser(Authenticatable $user): static
    {
        $this->user = $user;

        return $this;
    }
}
