<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class CodeOfBankingPracticeType extends DataTransferObject
{
    public string $UniqueID;

    public ?string $question1;

    public ?string $question2;

    public ?ReferencesType $q2References;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
