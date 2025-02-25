<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperContent;

use App\Data\Data;
use App\Models\Application\Group;
use App\Values\AustralianPhoneNumber;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class BrokerContactDetailsGroupData extends Data
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly string $phone,
        public readonly string $email,
        public readonly string $abn,
        public readonly string $address,
    ) {}

    public static function fromGroupId(string $groupId): self
    {
        $group = Group::findOrFail($groupId);

        $locality = $group->formatAddressLocality() ? ', '.$group->formatAddressLocality() : '';

        return new self(
            id: $groupId,
            name: $group->name,
            phone: AustralianPhoneNumber::make($group->phone ?: '')->formatted(),
            email: $group->email ?? '',
            abn: $group->abn ?? '',
            address: $group->address
                ? trim($group->address.$locality)
                : '',
        );
    }
}
