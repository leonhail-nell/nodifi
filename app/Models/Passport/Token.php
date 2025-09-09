<?php

namespace App\Models\Passport;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Laravel\Passport\Token as PassportToken;

class Token extends PassportToken
{
    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Passport\Client>
     */
    public function client(): BelongsTo
    {
        return parent::client();
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\User>
     */
    public function user(): BelongsTo
    {
        return parent::user();
    }
}
