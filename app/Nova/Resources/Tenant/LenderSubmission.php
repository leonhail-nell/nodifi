<?php

declare(strict_types=1);

namespace App\Nova\Resources\Tenant;

use App\Models\Application\LenderSubmission as LenderSubmissionModel;
use App\Nova\Resource;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\Code;
use Laravel\Nova\Fields\Date;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Http\Requests\NovaRequest;

class LenderSubmission extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<LenderSubmissionModel>
     */
    public static $model = LenderSubmissionModel::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'id';

    /**
     * Indicates if the resource should be displayed in the sidebar.
     *
     * @var bool
     */
    public static $displayInNavigation = true;

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'id',
    ];

    /**
     * Get the fields displayed by the resource.
     *
     * @param  \Laravel\Nova\Http\Requests\NovaRequest  $requests
     */
    public function fields(NovaRequest $request): array
    {
        return [
            ID::make()->sortable(),
            BelongsTo::make('Application')->readonly(),
            Text::make('Lender', fn (LenderSubmissionModel $l) => $l->lender->name)->readonly(),
            Boolean::make('Active')->readonly(),
            Text::make('Status')->readonly(),
            Date::make('Created At')->readonly()->filterable(),
            Date::make('Updated At')->readonly()->filterable(),
            Code::make('Request Payload', fn (LenderSubmissionModel $l) => json_encode(json_decode($l->payload('request')), JSON_PRETTY_PRINT))->onlyOnDetail()->readonly()->json(),
            Code::make('Response Payload', fn (LenderSubmissionModel $l) => json_encode(json_decode($l->payload('response')), JSON_PRETTY_PRINT))->onlyOnDetail()->readonly()->json(),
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
