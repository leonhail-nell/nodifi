<?php

declare(strict_types=1);

namespace App\Nova\Resources\Tenant;

use App\Enums\Platform;
use App\Models\Application as Models;
use App\Models\Application\Group;
use App\Nova\Resource;
use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\Date;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Http\Requests\NovaRequest;

/**
 * @mixin \App\Models\Application\PlatformDomain
 */
class PlatformDomain extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<\App\Models\Application\PlatformDomain>
     */
    public static $model = Models\PlatformDomain::class;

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
        'domain',
    ];

    /**
     * @param  \App\Models\Application\PlatformDomain  $model
     */
    public static function beforeCreate(NovaRequest $request, $model): void
    {
        $root = $model->platform->domain_root;

        $model->domain = is_null($root)
            ? $request->string('sub-domain')->toString()
            : $request->string('sub-domain').'.'.$root;
    }

    public function authorizedToDelete($request)
    {
        return $this->platform->isIntroducer() || $this->platform->isCustomerPortal();
    }

    public function authorizedToUpdate($request)
    {
        return false;
    }

    public function authorizedToReplicate($request)
    {
        return false;
    }

    /**
     * Get the fields displayed by the resource.
     *
     * @return array<int, \Laravel\Nova\Fields\Field>
     */
    public function fields(NovaRequest $request): array
    {
        return [
            ID::make()
                ->sortable(),

            BelongsTo::make('Platform')
                ->readonly($request->isUpdateOrUpdateAttachedRequest() || $request->input('viaResource') === 'platforms')
                ->required()
                ->rules([
                    function ($_, $value, Closure $fail) {
                        if (filled($value) && ! in_array($value, [
                            Platform::IntroducerPortal->id(),
                            Platform::CustomerPortal->id(),
                        ])) {
                            $fail('Only introducer and customer portal domains can be created from Nova.');
                        }
                    },
                ])
                ->sortable(),

            BelongsTo::make('Group')
                ->required()
                ->readonly($request->isUpdateOrUpdateAttachedRequest() || $request->input('viaResource') === 'groups')
                ->sortable(),

            Text::make('Domain')
                ->readonly()
                ->sortable(),

            Text::make('Sub-domain', resolveCallback: fn () => Str::before($this->domain, '.'))
                ->readonly($request->isUpdateOrUpdateAttachedRequest())
                ->help('The sub-domain must remain unique and should not conflict with any other platform domains or group slugs.')
                ->onlyOnForms()
                ->rules([
                    'required',
                    'string',
                    'max:255',
                    'min:3',
                    function ($_, $value, Closure $fail) {
                        $slug = Str::slug($value);

                        $domain = $slug.'.'.Models\Platform::findOrFail(request()->string('platform')->value())->domain_root;

                        $group = Group::findOrFail(request()->string('group')->value());

                        if (filled($otherGroup = Group::where('slug', $slug)->whereNot('id', $group->id)->first())) {
                            $fail("Platform sub-domain already in use as group slug for `{$otherGroup->name}`.");
                        }

                        if (filled($platformDomain = Models\PlatformDomain::where('domain', $domain)->first())) {
                            $fail("Platform domain already in use for group `{$platformDomain->group?->name}`.");
                        }
                    },
                ])
                ->fillUsing(fn () => [])
                ->sortable(),

            Date::make('Created At')
                ->readonly()
                ->sortable(),
        ];
    }

    /**
     * Get the cards available for the resource.
     *
     * @return array<int, \Laravel\Nova\Card>
     */
    public function cards(NovaRequest $request): array
    {
        return [];
    }

    /**
     * Get the filters available for the resource.
     *
     * @return array<int, \Laravel\Nova\Filters\Filter>
     */
    public function filters(NovaRequest $request): array
    {
        return [];
    }

    /**
     * Get the lenses available for the resource.
     *
     * @return array<int, \Laravel\Nova\Lenses\Lens>
     */
    public function lenses(NovaRequest $request): array
    {
        return [];
    }

    /**
     * Get the actions available for the resource.
     *
     * @return array<int, \Laravel\Nova\Actions\Action>
     */
    public function actions(NovaRequest $request): array
    {
        return [];
    }
}
