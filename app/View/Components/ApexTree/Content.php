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
        public string $header,
        public string $text,
        public string $subheading = '',
        public string $colour = '#bdbdbd',
        public string $textColour = '#000000',
    ) {}

    public static function fromNodeData(NodeData $nodeData): self
    {
        $entity = $nodeData->entity;
        $kindName = match (true) {
            $nodeData->kind->name === Kinds\Part::applicant()->label => 'Primary Borrower',
            $nodeData->kind->name === Kinds\Part::specialPurposeVehicle()->label => $nodeData->meta->purpose ?: 'Other Entity',
            default => $nodeData->kind->name,
        };

        return match (true) {
            $entity instanceof PersonEntityData => self::fromPerson($entity, $kindName),
            $entity instanceof BusinessEntityData => self::fromBusiness($entity, $kindName),
            default => throw new InvalidArgumentException('Unhandled entity type')
        };
    }

    private static function fromPerson(
        PersonEntityData $person,
        string $kindName = '',
    ): self {
        return new self(
            header: $person->name,
            text: sprintf('%s<br/>%s', $person->email, AustralianPhoneNumber::make($person->phone ?? '')->formatted()),
            subheading: $kindName,
        );
    }

    private static function fromBusiness(
        BusinessEntityData $business,
        string $kindName = '',
    ): self {
        return new self(
            header: $business->name,
            text: sprintf(
                '%s<br/>%s',
                $business->abn ? 'ABN: '.Abn::make($business->abn)->formatted : '',
                $business->acn ? 'ACN: '.Acn::make($business->acn)->formatted : ''
            ),
            subheading: sprintf('%s - %s', $business->kind->name, $kindName),
        );
    }

    public function withColours(
        string $colour,
        string $textColour,
    ): self {
        return new self(
            header: $this->header,
            text: $this->text,
            subheading: $this->subheading,
            colour: $colour,
            textColour: $textColour,
        );
    }
}
