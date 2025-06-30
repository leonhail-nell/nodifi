<?php

declare(strict_types=1);

namespace App\Nova\Resources\Tenant;

use App\Enums\AuState;
use App\Enums\Platform;
use App\Models\Scopes\PlatformUserScope;
use App\Nova\Actions\Tenants\DisableTwoFactor;
use App\Nova\Actions\Tenants\EmailAccountCreated;
use App\Nova\Resource;
use App\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Laravel\Nova\Fields\Avatar;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\Email;
use Laravel\Nova\Fields\Hidden;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\MorphOne;
use Laravel\Nova\Fields\Password;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\PennantTool\PennantTool;

/**
 * @mixin \App\User
 */
class IntroducerUser extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<User>
     */
    public static $model = User::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'email';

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
        'id', 'email', 'name', 'first_name', 'last_name', 'phone', 'email', 'nodificrm_id',
    ];

    /**
     * Sync the group after creating a user.
     *
     * @param  \App\User  $model
     */
    public static function afterCreate(NovaRequest $request, $model): void
    {
        $model->groups()->sync($request->introducerGroup);
        $model->userSetting()->create();
    }

    /**
     * Sync the group after updating a user.
     *
     * @param  \App\User  $model
     */
    public static function afterUpdate(NovaRequest $request, Model $model): void
    {
        $model->groups()->sync($request->introducerGroup);
    }

    /**
     * @param  \Illuminate\Database\Eloquent\Builder<\App\User>  $query
     */
    public static function indexQuery(NovaRequest $request, $query)
    {
        return $query->introducerUser()->withoutGlobalScope(PlatformUserScope::class);
    }

    public function title()
    {
        return "{$this->name} ({$this->introducerGroup?->name})";
    }

    /**
     * Get the fields displayed by the resource.
     */
    public function fields(NovaRequest $request): array
    {
        return [
            ID::make()->sortable(),

            BelongsTo::make('Introducer Group')
                ->rules([
                    Rule::exists('groups', 'id')->where(fn ($query) => $query
                        ->whereNotNull('destination_group_id')
                        ->where('active', true)
                    ),
                ]),

            MorphOne::make('User Setting'),

            Hidden::make('Platform')->default(fn () => Platform::IntroducerPortal),

            Hidden::make('Created By', 'created_by_user_id')
                ->default(fn ($request) => $request->user()?->id),

            Text::make('NodifiCRM ID')
                ->required()
                ->sortable(),

            Email::make('Email')
                ->sortable()
                ->rules('required', 'email', 'max:255')
                ->creationRules([
                    Rule::unique('users', 'email')->where('platform', Platform::IntroducerPortal),
                ])
                ->updateRules([
                    Rule::unique('users', 'email')->where('platform', Platform::IntroducerPortal)->ignore($request->resourceId),
                ]),

            Text::make('Title', 'title')->onlyOnForms(),

            Text::make('First name', 'first_name')
                ->required()
                ->sortable(),

            Text::make('Last name', 'last_name')
                ->required()
                ->sortable(),

            Text::make('Phone', 'phone')->onlyOnForms(),

            Text::make('Address', 'address')->onlyOnForms(),

            Select::make('State')
                ->filterable()
                ->options(array_flip(AuState::options())),

            Password::make('Password')
                ->onlyOnForms()
                ->creationRules(['nullable', Rules\Password::defaults()])
                ->updateRules(['nullable', Rules\Password::defaults()]),

            Avatar::make('Photo')->store(function (Request $request, $model) {
                /** @var \App\User $user */
                $user = $model;

                return [
                    'photo' => $request->photo->storePublicly("users/{$user->id}/photos") ?: null,
                ];
            }),

            Boolean::make('Active')
                ->default(true)
                ->filterable()
                ->required(),

            DateTime::make('Created At')
                ->readonly()
                ->onlyOnDetail()
                ->filterable(),

            DateTime::make('Updated At')
                ->readonly()
                ->onlyOnDetail()
                ->filterable(),

            PennantTool::make()->canRun(fn (NovaRequest $request) => $request->user()?->hasRole('admin') ?? false),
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
        return [
            new DisableTwoFactor(),
            new EmailAccountCreated(),
        ];
    }
}
