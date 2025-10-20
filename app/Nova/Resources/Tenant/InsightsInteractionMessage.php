<?php

declare(strict_types=1);

namespace App\Nova\Resources\Tenant;

use App\Models\Application\InsightsInteractionMessage as InsightsInteractionMessageModel;
use App\Nova\Resource;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\Code;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\HasOne;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Http\Requests\NovaRequest;

class InsightsInteractionMessage extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<InsightsInteractionMessageModel>
     */
    public static $model = InsightsInteractionMessageModel::class;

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
    public static $displayInNavigation = false;

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'id', 'role',
    ];

    /**
     * Determine if this resource is available for navigation.
     */
    public static function availableForNavigation(Request $request): bool
    {
        return false;
    }

    /**
     * Determine if the current user can create new resources.
     */
    public static function authorizedToCreate(Request $request): bool
    {
        return false;
    }

    /**
     * Determine if the current user can update the given resource.
     */
    public function authorizedToUpdate(Request $request): bool
    {
        return false;
    }

    /**
     * Determine if the current user can delete the given resource.
     */
    public function authorizedToDelete(Request $request): bool
    {
        return false;
    }

    /**
     * Determine if the current user can restore the given resource.
     */
    public function authorizedToRestore(Request $request): bool
    {
        return false;
    }

    /**
     * Determine if the current user can force delete the given resource.
     */
    public function authorizedToForceDelete(Request $request): bool
    {
        return false;
    }

    /**
     * Get the fields displayed by the resource.
     */
    public function fields(NovaRequest $request): array
    {
        return [
            ID::make()->sortable(),

            BelongsTo::make('Interaction', 'interaction', InsightsInteraction::class)
                ->sortable()
                ->readonly(),

            Select::make('Role')
                ->options([
                    'User' => 'User',
                    'Assistant' => 'Assistant',
                ])
                ->displayUsingLabels()
                ->sortable()
                ->readonly(),

            Text::make('Content')
                ->readonly()
                ->showOnIndex()
                ->displayUsing(function ($value) {
                    return "<pre style='white-space: pre-wrap; font-family: inherit;'>".e($value).'</pre>';
                })
                ->asHtml(),

            Code::make('Request')
                ->json()
                ->readonly()
                ->onlyOnDetail(),

            Code::make('Response')
                ->json()
                ->readonly()
                ->onlyOnDetail(),

            DateTime::make('Created At')
                ->sortable()
                ->readonly(),

            HasOne::make('Feedback', 'feedback', InsightsInteractionMessageFeedback::class)
                ->readonly(),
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
