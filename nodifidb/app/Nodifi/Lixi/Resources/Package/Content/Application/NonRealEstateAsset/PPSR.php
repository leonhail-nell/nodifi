<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Lixi\Enum\CollateralClass;
use App\Nodifi\Lixi\Enum\CollateralType;
use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class PPSR extends FlexibleDataTransferObject
{
    public ?YesNo $PMSI;

    public ?YesNo $PPSRegistrable;

    public ?CollateralClass $collateralClass;

    public ?CollateralType $collateralType;

    public ?string $descriptionOfProceeds;

    public ?YesNo $proceedsToBeClaimed;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\PPSR\Registration[]|null */
    public ?array $registration;

    public ?YesNo $subjectToControl;

    public ?YesNo $subordinateRegistration;

    public ?string $subordinateToNumber;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'PMSI' => YesNo::tryFrom(data_get($parameters, 'PMSI')),
            'PPSRegistrable' => YesNo::tryFrom(data_get($parameters, 'PPSRegistrable')),
            'collateralClass' => CollateralClass::tryFrom(data_get($parameters, 'collateralClass')),
            'collateralType' => CollateralType::tryFrom(data_get($parameters, 'collateralType')),
            'proceedsToBeClaimed' => YesNo::tryFrom(data_get($parameters, 'proceedsToBeClaimed')),
            'subjectToControl' => YesNo::tryFrom(data_get($parameters, 'subjectToControl')),
            'subordinateRegistration' => YesNo::tryFrom(data_get($parameters, 'subordinateRegistration')),
        ]));
    }
}
