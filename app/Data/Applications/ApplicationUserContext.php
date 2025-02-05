<?php

declare(strict_types=1);

namespace App\Data\Applications;

use App\Data\Data;
use App\Models\Application\Application;
use App\User;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ApplicationUserContext extends Data
{
    public function __construct(
        public bool $isCoPilotReferredBy,
        public bool $isEditApplicationDisabled,
    ) {}

    public static function fromApplicationAndUser(Application $application, User $user): self
    {
        $isCoPilotReferredBy = $application->isCoPilotReferredBy($user);

        return new self(
            isCoPilotReferredBy: $isCoPilotReferredBy,
            isEditApplicationDisabled: $application->isLocked() && $isCoPilotReferredBy,
        );
    }
}
