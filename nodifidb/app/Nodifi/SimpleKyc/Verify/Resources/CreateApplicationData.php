<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class CreateApplicationData extends FlexibleDataTransferObject
{
    public string $applicationId;

    public string $treeUrl;

    public string $reportUrl;

    public string $guestUrl;

    public string $pdfUrl;

    public BusinessOverview $businessOverview;

    /** @var \App\Nodifi\SimpleKyc\Verify\Resources\Person[] */
    public array $persons;

    /** @var \App\Nodifi\SimpleKyc\Verify\Resources\NonPerson[] */
    public array $nonPersons;

    /** @var \App\Nodifi\SimpleKyc\Verify\Resources\FlagToInvestigate[] */
    public array $flagsToInvestigate;
}
