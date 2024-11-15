<?php

namespace App\Http\Helpers\Auth;

use App\User;
use Closure;
use Config;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

class ResetPasswordProcess extends Password
{
    /**
     * Reset the password for the given token.
     *
     * @return mixed
     */
    public function reset(array $credentials, Closure $callback)
    {
        $user = $this->validateReset($credentials);

        if (! $user instanceof User) {
            return $user;
        }

        $password = $credentials['password'];

        $callback($user, $password);

        $this->deleteExisting($user);

        return Password::PASSWORD_RESET;
    }

    /**
     * Determine if a token record exists and is valid.
     */
    public function checkTokenExists(User $user, string $token): bool
    {
        $record = (array) $this->getTable()->where('email', $user->email)
            ->first();

        return $record &&
               ! $this->tokenExpired($user, $record['created_at']) &&
               Hash::check($token, $record['token']);
    }

    /**
     * Validate a password reset for the given credentials.
     *
     * @return \App\User|string
     */
    protected function validateReset(array $credentials)
    {
        $user = User::firstWhere([
            'email' => $credentials['email'],
            'active' => 1,
        ]);

        if (is_null($user)) {
            return Password::INVALID_USER;
        }

        if (! $this->checkTokenExists($user, $credentials['token'])) {
            return Password::INVALID_TOKEN;
        }

        return $user;
    }

    /**
     * Delete all existing reset tokens from the database.
     */
    protected function deleteExisting(User $user): int
    {
        return $this->getTable()->where('email', $user->email)
            ->delete();
    }

    /**
     * Determine if the token has expired.
     */
    protected function tokenExpired(User $user, string $createdAt): bool
    {
        $expire = $user->isRecentlyInvited()
            ? Config::get('auth.passwords.recently_invited_users.expire')
            : Config::get('auth.passwords.users.expire');

        return Date::parse($createdAt)
            ->addMinutes($expire)
            ->isPast();
    }

    /**
     * Get the table where the tokens was stored.
     */
    protected function getTable(): Builder
    {
        return DB::table(Config::get('auth.passwords.users.table'));
    }
}
