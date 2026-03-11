<?php

declare(strict_types=1);

namespace App\Calculators\Controllers;

use App\Calculators\Actions\DeleteCalculatorAction;
use App\Calculators\Actions\StoreCalculatorAction;
use App\Calculators\Actions\UpdateCalculatorAction;
use App\Calculators\Data\CalculatorData;
use App\Calculators\Enums\CalculatorType;
use App\Calculators\Enums\DataSource;
use App\Calculators\Requests\DeleteCalculatorRequest;
use App\Calculators\Requests\StoreCalculatorRequest;
use App\Calculators\Requests\UpdateCalculatorRequest;
use App\Models;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Spatie\LaravelData\PaginatedDataCollection;

class CalculatorController
{
    /**
     * @return \Spatie\LaravelData\PaginatedDataCollection<array-key, \App\Calculators\Data\CalculatorData>
     */
    public function index(
        Request $request,
        Models\Application\Application $application,
    ): PaginatedDataCollection {
        return CalculatorData::collect($application->calculators()->paginate(
            perPage: min($request->integer('perPage') ?: 30, 100),
        ), PaginatedDataCollection::class);
    }

    public function show(
        Models\Application\Application $application,
        Models\Application\Calculator $calculator,
    ): CalculatorData {
        return CalculatorData::from($calculator);
    }

    public function store(
        StoreCalculatorRequest $request,
        Models\Application\Application $application,
        StoreCalculatorAction $action,
    ): CalculatorData {
        return CalculatorData::from(
            $action->__invoke(
                type: $request->enum('type', CalculatorType::class),
                input: $request->input('input'),
                dataSource: $request->enum('dataSource', DataSource::class),
                aggregateChildren: $request->collect('aggregateChildren'),
                parties: $request->collect('parties'),
                application: $application
            ),
        );
    }

    public function update(
        UpdateCalculatorRequest $request,
        Models\Application\Application $application,
        Models\Application\Calculator $calculator,
        UpdateCalculatorAction $action,
    ): CalculatorData {
        return CalculatorData::from(
            $action->__invoke(
                calculator: $calculator,
                input: $request->input('input'),
                dataSource: $request->enum('dataSource', DataSource::class),
                aggregateChildren: $request->collect('aggregateChildren'),
                parties: $request->collect('parties'),
            ),
        );
    }

    public function destroy(
        DeleteCalculatorRequest $request,
        Models\Application\Application $application,
        Models\Application\Calculator $calculator,
        DeleteCalculatorAction $action,
    ): Response {
        $action($calculator);

        return response()->noContent();
    }
}
