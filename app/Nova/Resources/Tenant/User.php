<?php

declare(strict_types=1);

namespace App\Nova\Resources\Tenant;

use App\Enums\AuState;
use App\Enums\Platform;
use App\Models\Application\Group;
use App\Nova\Actions\Tenants\DisableTwoFactor;
use App\Nova\Actions\Tenants\EmailAccountCreated;
use App\Nova\Actions\Tenants\GenerateAPIToken;
use App\Nova\Actions\ValidateBrokerSetup;
use App\Nova\Resource;
use App\Nova\Resources\Passport\PersonalAccessToken;
use App\User as UserModel;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Laravel\Nova\Fields\Avatar;
use Laravel\Nova\Fields\BelongsToMany;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\Email;
use Laravel\Nova\Fields\HasMany;
use Laravel\Nova\Fields\HasOne;
use Laravel\Nova\Fields\Hidden;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Password;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\URL;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\PennantTool\PennantTool;

class User extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<UserModel>
     */
    public static $model = UserModel::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'username';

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
        'id', 'username', 'email', 'name', 'first_name', 'last_name', 'phone', 'email', 'mycrm_id',
    ];

    public static $with = ['groups'];

    /**
     * Sync the group and creates the user setting (if not setup already) after creating the user.
     *
     * @param  UserModel  $model
     */
    public static function afterCreate(NovaRequest $request, $model): void
    {
        $model->groups()->syncWithoutDetaching($request->input('group'));

        $model->userSetting()->updateOrCreate([
            'settingable_id' => $model->id,
            'settingable_type' => 'users',
        ], [
            'b2b' => ! $model->isCustomerPortalUser(),
        ]);
    }

    /**
     * Get the fields displayed by the resource.
     */
    public function fields(NovaRequest $request): array
    {
        return [
            ID::make()->sortable(),

            HasMany::make('API Tokens', 'tokens', PersonalAccessToken::class)->onlyOnDetail(),

            Hidden::make('Created By', 'created_by_user_id')
                ->default(fn ($request) => $request->user()?->id),

            Select::make('Platform')
                ->required()
                ->options(array_flip(Platform::options()))
                ->default(fn () => Platform::Nodifi->value)
                ->sortable()
                ->filterable(),

            Boolean::make('Active')
                ->filterable()
                ->required(),

            Avatar::make('Photo')
                ->store(function (Request $request, $model) {
                    return [
                        'photo' => $request->input('photo')->storePublicly("users/{$model->id}/photos") ?: null,
                    ];
                }),

            Text::make('Username')
                ->sortable()
                ->rules('required', 'max:255'),

            Text::make('First name', 'first_name')
                ->sortable(),

            Text::make('Last name', 'last_name')
                ->sortable(),

            Select::make('State')
                ->filterable()
                ->options(array_flip(AuState::options())),

            Text::make('Phone', 'phone')->onlyOnForms(),

            Text::make('Title', 'title')->onlyOnForms(),

            Email::make('Email')
                ->sortable()
                ->rules('required', 'email', 'max:255')
                ->creationRules('unique:users,email')
                ->updateRules('unique:users,email,{{resourceId}}'),

            Text::make('Address', 'address')->onlyOnForms(),

            Password::make('Password')
                ->onlyOnForms()
                ->creationRules('nullable', Rules\Password::defaults())
                ->updateRules('nullable', Rules\Password::defaults()),

            Select::make('Group', 'group')
                ->options(fn () => Group::pluck('name', 'id'))
                ->searchable()
                ->showOnCreating()
                ->hideWhenUpdating()
                ->hideFromDetail()
                ->hideFromIndex()
                ->required()
                ->creationRules('required', Rule::exists('groups', 'id'))
                ->fillUsing(function ($request, $model) {
                    /** @var UserModel $model */
                    $model->forceFill([
                        'default_group_id' => $request->input('group'),
                    ])->save();
                }),

            Select::make('Default Group', 'default_group_id')
                ->options($this->resource?->groups->pluck('name', 'id') ?? collect())
                ->hideWhenCreating(),

            Text::make('MyCRM ID')
                ->sortable(),

            URL::make('MyCRM Broker Details', function (UserModel $user) {
                return filled($user->mycrm_id)
                    ? "https://mycrm.finance/app/contact/adviser/0/{$user->mycrm_id}/adviser-details"
                    : null;
            })
                ->displayUsing(fn () => '🔗 (external)')
                ->onlyOnDetail(),

            BelongsToMany::make('Roles'),

            BelongsToMany::make('Groups')->searchable(),

            HasOne::make('User Setting'),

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
            app(ValidateBrokerSetup::class)
                ->confirmText('Are you sure you want to validate the broker credit license?')
                ->confirmButtonText('Validate')
                ->cancelButtonText('Cancel'),
            new EmailAccountCreated(),
            new GenerateAPIToken(),
        ];
    }
}
