<?php

declare(strict_types=1);

namespace App\Nova\Resources\Knowledge;

use App\Models\Knowledge\LenderFacet as LenderFacetModel;
use App\Nova\Resource;
use Illuminate\Support\Str;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Trix;
use Laravel\Nova\Http\Requests\NovaRequest;

class Facet extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<LenderFacetModel>
     */
    public static $model = LenderFacetModel::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'type';

    /**
     * Indicates if the resource should be displayed in the sidebar.
     *
     * @var bool
     */
    public static $displayInNavigation = false;

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [];

    /**
     * Get the fields displayed by the resource.
     */
    public function fields(NovaRequest $request): array
    {
        return [
            BelongsTo::make('Lender', resource: Lender::class),
            Select::make('Applicant Type')->options([
                'Consumer' => 'Consumer',
                'Commercial' => 'Commercial',
            ]),
            Select::make('Loan Type')->options([
                'Secured' => 'Secured',
                'Unsecured' => 'Unsecured',
            ]),
            Select::make('Type')->options(Facet::pluck('type')->unique()->mapWithKeys(fn ($value) => [
                $value => Str::title(Str::replace('-', ' ', $value)), // @phpstan-ignore-line
            ]))->displayUsingLabels(),
            Text::make('Label'),
            Trix::make('Summary'),
        ];
    }

    /**
     * Get the cards available for the request.
     */
    public function cards(NovaRequest $request): array
    {
        return [];
    }

    /**
     * Get the filters available for the resource.
     */
    public function filters(NovaRequest $request): array
    {
        return [];
    }

    /**
     * Get the lenses available for the resource.
     */
    public function lenses(NovaRequest $request): array
    {
        return [];
    }

    /**
     * Get the actions available for the resource.
     */
    public function actions(NovaRequest $request): array
    {
        return [];
    }
}
