<?php

declare(strict_types=1);

namespace App\Nodifi\Support\RestructureApplication\Concerns;

trait VoidCurrentPrivacy
{
    protected function voidCurrentPrivacyForPeople(): void
    {
        $this->application->people->each(fn ($person) => $person->privacyDisclosures
            ->filter->isCurrent()
            ->each->void()
        );
    }
}
