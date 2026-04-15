<?php

namespace App\Models\Passport;

use App\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Laravel\Passport\Token as PassportToken;

class Token extends PassportToken
{
    /**
     * @return BelongsTo<Client>
     */
    public function client(): BelongsTo
    {
        return parent::client();
    }

    /**
     * @return BelongsTo<User>
     */
    public function user(): BelongsTo
    {
        return parent::user();
    }
}
