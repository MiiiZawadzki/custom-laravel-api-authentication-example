<?php

namespace App\Services\Authentication\Providers;

use Illuminate\Auth\GenericUser;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\UserProvider;
use Illuminate\Support\Collection;

class ConfigUserProvider implements UserProvider
{
    public function __construct(
        protected readonly Collection $users
    ) {}

    /**
     * Retrieve a user by their unique identifier.
     *
     * @param  mixed  $identifier
     */
    public function retrieveById($identifier): ?Authenticatable
    {
        $user = $this->users
            ->first(fn ($u) => $u['id'] == $identifier);

        return $user ? new GenericUser($user) : null;
    }

    /**
     * Retrieve a user by their unique identifier and "remember me" token.
     *
     * @param  mixed  $identifier
     * @param  string  $token
     */
    public function retrieveByToken($identifier, #[\SensitiveParameter] $token): ?Authenticatable
    {
        // not used in stateless API
        return null;
    }

    /**
     * Update the "remember me" token for the given user in storage.
     *
     * @param  string  $token
     */
    public function updateRememberToken(Authenticatable $user, #[\SensitiveParameter] $token): void {}

    /**
     * Retrieve a user by the given credentials.
     */
    public function retrieveByCredentials(#[\SensitiveParameter] array $credentials): ?Authenticatable
    {
        if (empty($credentials['user_key'])) {
            return null;
        }

        $userKey = $credentials['user_key'];

        if ($this->users->has($userKey)) {
            return new GenericUser($this->users->get($userKey));
        }

        return null;
    }

    /**
     * Validate a user against the given credentials.
     */
    public function validateCredentials(Authenticatable $user, #[\SensitiveParameter] array $credentials): bool
    {
        $userKey = $credentials['user_key'] ?? null;

        if (! $userKey || ! $this->users->has($userKey)) {
            return false;
        }

        return $this->users->get($userKey)['id'] === $user->getAuthIdentifier();
    }

    /**
     * Rehash the user's password if required and supported.
     */
    public function rehashPasswordIfRequired(Authenticatable $user, #[\SensitiveParameter] array $credentials, bool $force = false): void {}
}
