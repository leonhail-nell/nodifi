<?php

declare(strict_types=1);

namespace App\Actions\Fortify\Data\Responses;

use App\Data\Data;
use App\User;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptType;

#[TypeScript]
final class SetupTwoFactorAuthenticationData extends Data
{
    public function __construct(
        public string $qrCode,
        public string $qrSecret,
        #[TypeScriptType('string[]')]
        public array $recoveryCodes,
    ) {}

    public static function fromUser(User $user)
    {
        // This method can return null despite the doc block
        /** @var ?array $recoveryCodes */
        $recoveryCodes = $user->recoveryCodes();

        return new self(
            qrCode: $user->twoFactorQrCodeSvg(),
            qrSecret: decrypt($user->two_factor_secret ?? ''),
            recoveryCodes: $recoveryCodes ?? []
        );
    }
}
