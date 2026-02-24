<?php

declare(strict_types=1);

namespace App\SMS\Data\Responses;

use App\Data\Data;
use App\Models\Application\Person;
use App\Models\Crm\Individual;
use App\SMS\Requests\CreateSmsMessageRequest;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class RecipientData extends Data
{
    public function __construct(
        public ?string $id,
        public ?string $name,
        public string $mobilePhone,
    ) {}

    public static function fromCreateSmsRequest(CreateSmsMessageRequest $request): self
    {
        return new self(
            id: $request->input('recipient.id'),
            name: $request->input('recipient.name'),
            mobilePhone: $request->input('recipient.mobilePhone'),
        );
    }

    public static function fromPerson(Person $recipient): self
    {
        return new self(
            id: $recipient->id,
            name: $recipient->name,
            mobilePhone: $recipient->mobile_phone ?: '',
        );
    }

    public static function fromIndividual(Individual $individual): self
    {
        return new self(
            id: $individual->id,
            name: $individual->display_name,
            mobilePhone: $individual->phone?->value() ?? '',
        );
    }
}
