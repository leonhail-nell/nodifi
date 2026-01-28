<?php

declare(strict_types=1);

namespace App\Nova\Resources\Tenant;

use App\Models\Application as Models;
use App\Nova\Resource;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Http\Requests\NovaRequest;

class DocumentationAccessLog extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<\App\Models\Application\DocumentationAccessLog>
     */
    public static $model = Models\DocumentationAccessLog::class;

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
        'id',
        'ip_address',
    ];

    /**
     * Indicates if the resource should be displayed in the sidebar.
     *
     * @var bool
     */
    public static $displayInNavigation = false;

    /**
     * The logical group associated with the resource.
     *
     * @var string
     */
    public static $group = 'System';

    /**
     * Prevent creation via Nova.
     */
    public static function authorizedToCreate(Request $request): bool
    {
        return false;
    }

    /**
     * Get the fields displayed by the resource.
     *
     * @return array
     */
    public function fields(NovaRequest $request)
    {
        return [
            ID::make()
                ->asBigInt()
                ->sortable(),

            BelongsTo::make('Access Key', 'documentationAccessKey', DocumentationAccessKey::class)
                ->readonly()
                ->sortable(),

            BelongsTo::make('Group', 'group', Group::class)
                ->readonly()
                ->sortable(),

            Text::make('Accessible Groups')
                ->readonly()
                ->sortable()
                ->help('Which documentation groups were accessible at time of request'),

            Text::make('IP Address')
                ->readonly()
                ->sortable(),

            Text::make('User Agent')
                ->readonly()
                ->hideFromIndex()
                ->displayUsing(fn ($value) => $value ? substr($value, 0, 100) : null),

            DateTime::make('Accessed At', 'created_at')
                ->readonly()
                ->sortable()
                ->help('When the documentation was accessed'),
        ];
    }

    /**
     * Prevent deleting logs.
     */
    public function authorizedToDelete(Request $request): bool
    {
        return false;
    }

    /**
     * Prevent updating logs.
     */
    public function authorizedToUpdate(Request $request): bool
    {
        return false;
    }

    /**
     * Prevent replicating logs.
     */
    public function authorizedToReplicate(Request $request): bool
    {
        return false;
    }
}
