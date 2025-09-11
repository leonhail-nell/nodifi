<?php

declare(strict_types=1);

namespace App\Nova\Resources\Knowledge;

use App\Models\Knowledge\Lender as LenderModel;
use App\Nova\Resource;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\BooleanGroup;
use Laravel\Nova\Fields\Date;
use Laravel\Nova\Fields\HasMany;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Http\Requests\NovaRequest;
use Outl1ne\MultiselectField\Multiselect;

class Lender extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<LenderModel>
     */
    public static $model = LenderModel::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'name';

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'id', 'name',
    ];

    public static function uriKey()
    {
        return 'knowledge-lenders';
    }

    /**
     * Get the fields displayed by the resource.
     */
    public function fields(NovaRequest $request): array
    {
        return [
            ID::make()->sortable(),

            Text::make('Name')
                ->sortable()
                ->rules('required', 'max:255'),
            Multiselect::make('Applicant Types')->options([
                'Consumer' => 'Consumer',
                'Commercial' => 'Commercial',
            ]),
            Multiselect::make('Loan Types')->options([
                'Secured' => 'Secured',
                'Unsecured' => 'Unsecured',
            ]),
            Multiselect::make('LMG Vertical')->options([
                'LMG Asset Finance' => 'LMG Asset Finance',
                'LMG Commercial' => 'LMG Commercial',
            ]),
            BooleanGroup::make('Categories')->options([
                'Subprime' => 'Subprime',
                'Midprime' => 'Midprime',
                'Prime' => 'Prime',
            ]),
            Text::make('Box Folder ID')->help('The ID of the Box Folder for Lender Hub Documents.'),
            HasMany::make('Lender Contacts', 'contacts', LenderContact::class),
            HasMany::make('Facets', resource: Facet::class),
            Boolean::make('Centrelink Only'),
            Boolean::make('Show in Knowledge'),
            Boolean::make('Show in Lender Hub'),
            Date::make('Active From'),
            Date::make('Active To'),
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
