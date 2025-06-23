<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperContent;

use App\Data\Data;
use App\User;
use App\Values\AustralianPhoneNumber;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class BrokerContactDetailsUserData extends Data
{
    public function __construct(
        public string $id,
        public string $name,
        public string $phone,
        public string $email,
    ) {}

    public static function fromUserId(string $userId): self
    {
        $user = User::findOrFail($userId);

        return new self(
            id: $userId,
            name: (string) ($user->name ?: $user->username),
            phone: AustralianPhoneNumber::make($user->phone ?: '')->formatted(),
            email: $user->email ?? ''
        );
    }

    public static function fromUser(User $user): self
    {
        return new self(
            id: $user->id,
            name: (string) ($user->name ?: $user->username),
            phone: AustralianPhoneNumber::make($user->phone ?: '')->formatted(),
            email: $user->email ?? ''
        );
    }
}
