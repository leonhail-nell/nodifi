<?php

namespace App;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table('password_resets', incrementing: false, timestamps: false)]
class PasswordReset extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email' => 'string',
            'token' => 'string',
            'created_at' => 'datetime',
        ];
    }
}
