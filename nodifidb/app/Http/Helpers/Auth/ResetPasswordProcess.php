<?php

namespace App\Http\Helpers\Auth; 

use Closure;
use Config;
use Illuminate\Auth\Passwords\DatabaseTokenRepository;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;

use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

use App\User;

class ResetPasswordProcess
{
    
    /**
     * Reset the password for the given token.
     *
     * @param  array  $credentials
     * @param  \Closure  $callback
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
     * Validate a password reset for the given credentials.
     *
     * @param  array  $credentials
     * @return \App\User|string
     */
    protected function validateReset(array $credentials)
    {
        
        $user = User::where('email', $credentials['email'])
                     ->where('username', $credentials['username'])
                     ->first();
        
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
     *
     * @param  \App\User  $user
     * @return int
     */
    protected function deleteExisting($user)
    {
        return $this->getTable()->where('username', $user->username)
                                ->where('email', $user->email)
                                ->delete();
    }
    
    /**
     * Determine if a token record exists and is valid.
     *
     * @param  \App\User  $user
     * @param  string  $token
     * @return bool
     */
    public function checkTokenExists($user, $token)
    {
        
        $record = (array) $this->getTable()->where('username', $user->username)
                        ->where('email', $user->email)
                        ->first();

        return $record &&
               ! $this->tokenExpired($record['created_at']) &&
               Hash::check($token, $record['token']);
    }
    
    /**
     * Determine if the token has expired.
     *
     * @param  string  $createdAt
     * @return bool
     */
    protected function tokenExpired($createdAt)
    {
        return Carbon::parse($createdAt)->addSeconds((Config::get('auth.passwords.users.expire')*60))->isPast();
    }
    
    /**
     * Get the table where the tokens was stored
     *
     * @return \Illuminate\Database\Query\Builder
     */
    protected function getTable()
    {
        return DB::table(Config::get('auth.passwords.users.table'));
    }
    
}





     