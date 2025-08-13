<?php

declare(strict_types=1);

namespace App\View\Components\ApexTree;

use App\ApplicationForms\RoleTree\Data\Responses\BusinessEntityData;
use App\ApplicationForms\RoleTree\Data\Responses\NodeData;
use App\ApplicationForms\RoleTree\Data\Responses\PersonEntityData;
use App\Nodifi\Enum\Kinds;
use App\Values\Abn;
use App\Values\Acn;
use App\Values\AustralianPhoneNumber;
use InvalidArgumentException;

readonly class Content
{
    public function __construct(
        public string $purpose = '',
        public string $entityName = '',
        public string $partKindName = '',
        public string $entityKind = '',
        public string $text = '',
        public string $colour = '#bdbdbd',
        public string $textColour = '#000000',
    ) {}

    public static function fromNodeData(NodeData $nodeData): self
    {
        $entity = $nodeData->entity;
        $partKindName = match (true) {
            $nodeData->kind->name === Kinds\Part::applicant()->label => 'Primary Entity',
            $nodeData->kind->name === Kinds\Part::specialPurposeVehicle()->label => 'Entity',
            $nodeData->kind->name === Kinds\Part::guarantor()->label => 'Guarantor',
            default => $nodeData->kind->name,
        };
        $purpose = match (true) {
            $nodeData->kind->name === Kinds\Part::applicant()->label => 'Primary Entity',
            $nodeData->kind->name === Kinds\Part::guarantor()->label => 'Guarantor',
            default => $nodeData->meta->purpose ?: 'Entity',
        };

        return match (true) {
            $entity instanceof PersonEntityData => self::fromPerson($entity, $partKindName, $purpose),
            $entity instanceof BusinessEntityData => self::fromBusiness($entity, $partKindName, $purpose),
            default => throw new InvalidArgumentException('Unhandled entity type')
        };
    }

    private static function fromPerson(
        PersonEntityData $person,
        string $partKindName = '',
        string $purpose = '',
    ): self {
        return new self(
            entityName: $person->name,
            partKindName: $partKindName,
            purpose: $purpose,
            entityKind: $person->kind->name,
            text: sprintf('%s<br/>%s', $person->email, AustralianPhoneNumber::make($person->phone ?? '')->formatted()),
        );
    }

    private static function fromBusiness(
        BusinessEntityData $business,
        string $partKindName = '',
        string $purpose = '',
    ): self {
        return new self(
            entityName: $business->name,
            partKindName: $partKindName,
            purpose: $purpose,
            entityKind: $business->kind->name,
            text: sprintf(
                '%s<br/>%s',
                $business->abn ? 'ABN: '.Abn::make($business->abn)->formatted : '',
                $business->acn ? 'ACN: '.Acn::make($business->acn)->formatted : ''
            ),
        );
    }

    public function withColours(
        string $colour,
        string $textColour,
    ): self {
        return new self(
            purpose: $this->purpose,
            entityName: $this->entityName,
            partKindName: $this->partKindName,
            entityKind: $this->entityKind,
            text: $this->text,
            colour: $colour,
            textColour: $textColour,
        );
    }
}
