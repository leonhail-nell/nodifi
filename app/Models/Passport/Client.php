<?php

declare(strict_types=1);

namespace App\Models\Passport;

use App\Models\Application\Group;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Laravel\Passport\Client as PassportClient;

class Client extends PassportClient
{
    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(Group::class);
    }
}
