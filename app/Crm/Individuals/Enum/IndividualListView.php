<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Enum;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum IndividualListView: string
{
    case AllIndividuals = 'allIndividuals';

    case AllIntroducers = 'allIntroducers';

    case UpcomingBirthdays = 'upcomingBirthdays';

    public function isAllIndividuals(): bool
    {
        return $this === self::AllIndividuals;
    }

    public function isAllIntroducers(): bool
    {
        return $this === self::AllIntroducers;
    }

    public function isUpcomingBirthdays(): bool
    {
        return $this === self::UpcomingBirthdays;
    }
}
