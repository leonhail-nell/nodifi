<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\DataTransferObjects;

use App\Lenders\Integrations\Macquarie\Enum\AssetSubtype;
use App\Lenders\Integrations\Macquarie\Enum\FinanceType;
use App\Lenders\Integrations\Macquarie\Enum\YesNo;
use Spatie\DataTransferObject\DataTransferObject;

abstract class SubmitApplication extends DataTransferObject
{
    public YesNo $privacyDisclosure;

    public AssetSubtype $assetSubtype;

    public FinanceType $financeType;

    public YesNo $foreseeableChanges;

    /** * @var \App\Lenders\Integrations\Macquarie\DataTransferObjects\Asset[] */
    public array $assets;

    public ?Quotation $quotation;

    /** * @return \App\Lenders\Integrations\Macquarie\DataTransferObjects\CommentTexts[] */
    public array $commentTexts;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'assetSubtype' => AssetSubtype::from($parameters['assetSubtype']),
            'financeType' => FinanceType::from($parameters['financeType']),
            'privacyDisclosure' => YesNo::from($parameters['privacyDisclosure']),
        ]));
    }
}
