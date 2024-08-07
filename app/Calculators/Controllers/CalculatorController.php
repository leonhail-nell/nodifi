<?php

declare(strict_types=1);

namespace App\Calculators\Controllers;

use App\Calculators\Actions\DeleteCalculatorAction;
use App\Calculators\Actions\StoreCalculatorAction;
use App\Calculators\Actions\UpdateCalculatorAction;
use App\Calculators\Data\CalculatorData;
use App\Calculators\Enums\CalculatorType;
use App\Calculators\Requests\DeleteCalculatorRequest;
use App\Calculators\Requests\StoreCalculatorRequest;
use App\Calculators\Requests\UpdateCalculatorRequest;
use App\Enums\ApiGroup;
use App\Models;
use App\OpenApi\Attributes;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Spatie\LaravelData\PaginatedDataCollection;

class CalculatorController
{
    /**
     * @return \Spatie\LaravelData\PaginatedDataCollection<\App\Calculators\Calculator>
     */
    #[Attributes\Operation('Get Application Calculators')]
    #[Attributes\Tag(ApiGroup::ApplicationFormsCalculations->value)]
    #[Attributes\Response(CalculatorData::class, isCollection: true, isPaginated: true)]
    public function index(
        Request $request,
        Models\Application\Application $application,
    ): PaginatedDataCollection {
        return CalculatorData::collection($application->calculators()->paginate(
            perPage: min($request->integer('perPage') ?: 30, 100),
        ));
    }

    #[Attributes\Operation('Get Application Calculator')]
    #[Attributes\Tag(ApiGroup::ApplicationFormsCalculations->value)]
    #[Attributes\Response(CalculatorData::class)]
    public function show(
        Models\Application\Application $application,
        Models\Application\Calculator $calculator,
    ): CalculatorData {
        return CalculatorData::from($calculator);
    }

    #[Attributes\Operation('Create Application Calculator')]
    #[Attributes\Tag(ApiGroup::ApplicationFormsCalculations->value)]
    #[Attributes\Response(CalculatorData::class)]
    #[Attributes\Request(StoreCalculatorRequest::class)]
    public function store(
        StoreCalculatorRequest $request,
        Models\Application\Application $application,
        StoreCalculatorAction $action,
    ): CalculatorData {
        return CalculatorData::from(
            $action->__invoke(
                type: $request->enum('type', CalculatorType::class),
                input: $request->input('input'),
                aggregateChildren: $request->collect('aggregateChildren'),
                parties: $request->collect('parties'),
                application: $application
            ),
        );
    }

    #[Attributes\Operation('Update Application Calculator')]
    #[Attributes\Tag(ApiGroup::ApplicationFormsCalculations->value)]
    #[Attributes\Response(CalculatorData::class)]
    #[Attributes\Request(UpdateCalculatorRequest::class)]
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
                aggregateChildren: $request->collect('aggregateChildren'),
                parties: $request->collect('parties'),
            ),
        );
    }

    #[Attributes\Operation('Delete Application Calculator')]
    #[Attributes\Tag(ApiGroup::ApplicationFormsCalculations->value)]
    #[Attributes\Response(status: Response::HTTP_NO_CONTENT)]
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
