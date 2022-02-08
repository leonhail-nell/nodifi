<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ASICOrganisationDetails extends FlexibleDataTransferObject
{
    public ASICOrganisationDetailsItem $ASICOrganisationDetailsItem;
}
