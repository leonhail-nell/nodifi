<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\BusinessChannelType;
use App\Nodifi\Lixi\Resources\Package\Content\Application\BusinessChannel\CreditAssessor;
use App\Nodifi\Lixi\Resources\Package\Content\Application\BusinessChannel\CreditManager;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class BusinessChannel extends FlexibleDataTransferObject
{
    use UniquelyIdentified;

    public ?string $ABN;

    public ?string $ACN;

    public ?string $companyName;

    public ?BusinessChannelType $type;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\BusinessChannel\CreditAssessor[]|null */
    public ?CreditAssessor $creditAssessor;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\BusinessChannel\CreditManager[]|null */
    public ?CreditManager $creditManager;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\BusinessChannel\PanelSolicitor[]|null */
    public ?array $panelSolicitor;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\BusinessChannel\RelationshipManager[]|null */
    public ?array $relationshipManager;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\BusinessChannel\SalesConsultant[]|null */
    public ?array $salesConsultant;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\BusinessChannel\SettlementSupportManager[]|null */
    public ?array $settlementSupportManager;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\BusinessChannel\SettlementSupportOfficer[]|null */
    public ?array $settlementSupportOfficer;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'type' => BusinessChannelType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
