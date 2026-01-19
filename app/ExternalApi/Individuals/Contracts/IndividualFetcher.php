<?php

declare(strict_types=1);

namespace App\ExternalApi\Individuals\Contracts;

use App\ExternalApi\Http\Resources\IndividualResource;
use App\User;

interface IndividualFetcher
{
    public function fetch(User $user, string $individualId): IndividualResource;
}
