<?php

declare(strict_types=1);

namespace App\Nova\Resources\Tenant;

use App\Models\Application as Models;
use App\Nova\Resource;
use App\Scramble\Actions\DiscoverHiddenDocumentationGroups;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\HasMany;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\MultiSelect;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Http\Requests\NovaRequest;

class DocumentationAccessKey extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<\App\Models\Application\DocumentationAccessKey>
     */
    public static $model = Models\DocumentationAccessKey::class;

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
        'name',
    ];

    /**
     * Indicates if the resource should be displayed in the sidebar.
     *
     * @var bool
     */
    public static $displayInNavigation = true;

    /**
     * The logical group associated with the resource.
     *
     * @var string
     */
    public static $group = 'System';

    /**
     * Prevent creation if no hidden documentation groups exist.
     */
    public static function authorizedToCreate(Request $request): bool
    {
        $discoveredGroups = app(DiscoverHiddenDocumentationGroups::class)->__invoke();

        return $discoveredGroups->isNotEmpty();
    }

    /**
     * Get the fields displayed by the resource.
     *
     * @return array
     */
    public function fields(NovaRequest $request)
    {
        $discoveredGroups = app(DiscoverHiddenDocumentationGroups::class)
            ->__invoke()
            ->mapWithKeys(fn (string $group) => [$group => $group])
            ->toArray();

        return [
            ID::make()
                ->asBigInt()
                ->sortable(),

            BelongsTo::make('Group', 'group', Group::class)
                ->searchable()
                ->required()
                ->sortable()
                ->help('The partner/integrator organisation this key belongs to'),

            Text::make('Name')
                ->sortable()
                ->required()
                ->rules('required', 'string', 'max:255')
                ->help('Descriptive name for this access key (e.g., "Production API Access")'),

            Text::make('Key')
                ->readonly()
                ->copyable()
                ->hideFromIndex()
                ->help('Auto-generated ULID base58 key (22 characters). Share this with the partner.'),

            MultiSelect::make('Allowed Groups')
                ->options($discoveredGroups)
                ->creationRules('required')
                ->updateRules('required')
                ->help('Select which documentation groups this key can access'),

            Boolean::make('Active')
                ->sortable()
                ->help('Inactive keys cannot access any documentation'),

            DateTime::make('Expires At')
                ->nullable()
                ->sortable()
                ->help('Leave empty for evergreen (non-expiring) keys'),

            DateTime::make('Created At')
                ->readonly()
                ->sortable()
                ->hideFromIndex(),

            DateTime::make('Updated At')
                ->readonly()
                ->sortable()
                ->hideFromIndex()
                ->hideFromDetail(),

            HasMany::make('Access Logs', 'accessLogs', DocumentationAccessLog::class),
        ];
    }

    /**
     * Prevent deleting keys (use soft deletes).
     */
    public function authorizedToDelete(Request $request): bool
    {
        return false;
    }

    /**
     * Prevent replicating keys.
     */
    public function authorizedToReplicate(Request $request): bool
    {
        return false;
    }
}
