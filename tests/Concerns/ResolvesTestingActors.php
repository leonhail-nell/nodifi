<?php

declare(strict_types=1);

namespace Tests\Concerns;

use App\User;

trait ResolvesTestingActors
{
    public function resolveActor(string $actor, bool $testing = true): ?User
    {
        if ($testing) {
            $actor = "testing.{$actor}";
        }

        return User::firstWhere('username', $actor);
    }
}
