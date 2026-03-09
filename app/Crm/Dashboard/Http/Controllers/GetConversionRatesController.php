<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Http\Controllers;

use App\Crm\Actions\Reports\ConversionRatesReport;
use App\Crm\Dashboard\Http\Requests\GetConversionRatesRequest;
use App\Data\Charts\CategoricalData;
use App\User;

final readonly class GetConversionRatesController
{
    public function __invoke(
        GetConversionRatesRequest $request,
        ConversionRatesReport $conversionRatesReport,
    ) {
        $user = $request->authenticatedUser();

        $brokers = $request->filled('userIds')
            ? User::query()
                ->accessible($user)
                ->whereIn('id', $request->input('userIds'))
                ->get()
            : null;

        return CategoricalData::fromTuples($conversionRatesReport->__invoke(
            brokerGroup: $user->defaultGroupOrFail(),
            brokers: $brokers,
        ));
    }
}
