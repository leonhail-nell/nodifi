<?php

declare(strict_types=1);

namespace App\Nova\Resources\Tenant;

use App\Models\Application\InsightsInteraction as InsightsInteractionModel;
use App\Nova\Resource;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\HasMany;
use Laravel\Nova\Fields\HasManyThrough;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Http\Requests\NovaRequest;
use Str;

class InsightsInteraction extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<InsightsInteractionModel>
     */
    public static $model = InsightsInteractionModel::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'id';

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'id', 'llm_model', 'knowledge_base',
    ];

    /**
     * Determine if this resource is available for navigation.
     */
    public static function availableForNavigation(Request $request): bool
    {
        return true;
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

            BelongsTo::make('User', 'user', \App\Nova\User::class)
                ->sortable()
                ->readonly(),

            Text::make('Title', 'title')
                ->displayUsing(fn (?string $value) => $value ? Str::limit($value, 100) : null)
                ->sortable()
                ->readonly(),

            DateTime::make('Created At')
                ->sortable()
                ->readonly(),

            DateTime::make('Updated At')
                ->sortable()
                ->readonly(),

            HasMany::make('Messages', 'messages', \App\Nova\Resources\Tenant\InsightsInteractionMessage::class)
                ->singularLabel('Message'),

            HasManyThrough::make('Feedback', 'feedback', \App\Nova\Resources\Tenant\InsightsInteractionMessageFeedback::class)
                ->singularLabel('Feedback'),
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
