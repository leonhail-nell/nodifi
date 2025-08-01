<?php

declare(strict_types=1);

namespace App\ClientPortal\Data\Responses;

use App\ClientPortal\Notifications\ClientPortalWelcomeNotification;
use App\Data\Data;
use App\Models\Application\Person;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class ClientPortalPeopleData extends Data
{
    public function __construct(
        public string $id,
        public string $name,
        public string $email,
        public bool $clientPortalAccessSent,
        public bool $factFindEnabled,
    ) {}

    public static function fromPerson(Person $person): self
    {
        return new self(
            $person->id,
            $person->display_name ?? '',
            $person->email ?? '',
            $person->notifications()
                ->where('type', ClientPortalWelcomeNotification::class)
                ->exists(),
            $person->application
                ?->users()
                ->where('people_id', $person->id)
                ->exists() ?: false,
        );
    }
}
