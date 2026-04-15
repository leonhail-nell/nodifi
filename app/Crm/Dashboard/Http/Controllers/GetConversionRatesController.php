<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Http\Controllers;

use App\Crm\Actions\Reports\ConversionRatesReport;
use App\Crm\Dashboard\Enums\IntroducerFilterType;
use App\Crm\Dashboard\Http\Requests\GetConversionRatesRequest;
use App\Data\Charts\CategoricalData;

final readonly class GetConversionRatesController
{
    public function __invoke(
        GetConversionRatesRequest $request,
        ConversionRatesReport $conversionRatesReport,
    ) {
        $user = $request->authenticatedUser();
        $introducerFilterType = IntroducerFilterType::tryFromNull($request->input('introducerType'));

        return CategoricalData::fromTuples($conversionRatesReport->__invoke(
            brokerGroup: $user->defaultGroupOrFail(),
            brokers: $request->brokers(
                user: $user,
                userIds: $request->collect('userIds'),
                introducerFilterType: $introducerFilterType,
            ),
            introducerGroups: $request->introducerGroups(
                user: $user,
                introducerType: $introducerFilterType,
                introducerGroupIds: $request->collect('introducerGroupIds'),
            ),
        ));
    }
}
