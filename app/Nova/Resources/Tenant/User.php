<?php

declare(strict_types=1);

namespace App\Nova\Resources\Tenant;

use App\Models\Application\Group;
use App\Models\Application\Lender;
use App\Nova\Actions\Tenants\DisableTwoFactor;
use App\Nova\Resource;
use App\User as UserModel;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Laravel\Nova\Fields\Avatar;
use Laravel\Nova\Fields\BelongsToMany;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\Email;
use Laravel\Nova\Fields\HasOne;
use Laravel\Nova\Fields\Hidden;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Password;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\URL;
use Laravel\Nova\Http\Requests\CreateResourceRequest;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Http\Requests\UpdateResourceRequest;
use Laravel\Nova\Panel;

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

    /**
     * Sync the group after creating a user.
     *
     * @param  \App\User  $model
     */
    public static function afterCreate(NovaRequest $request, $model): void
    {
        $model->groups()->syncWithoutDetaching($request->group);
    }

    /**
     * Get the fields displayed by the resource.
     */
    public function fields(NovaRequest $request): array
    {
        return [
            ID::make()->sortable(),

            Hidden::make('Created By', 'created_by_user_id')
                ->default(fn ($request) => $request->user()?->id),

            Boolean::make('Active')
                ->filterable()
                ->required(),

            Avatar::make('Photo')
                ->store(function (Request $request, $model) {
                    return [
                        'photo' => $request->photo->storePublicly("users/{$model->id}/photos") ?: null,
                    ];
                }),

            Text::make('Username')
                ->sortable()
                ->rules('required', 'max:255'),

            Text::make('First name', 'first_name')
                ->sortable(),

            Text::make('Last name', 'last_name')
                ->sortable(),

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
                ->creationRules('required', Rules\Password::defaults())
                ->updateRules('nullable', Rules\Password::defaults()),

            Select::make('Group', 'group')
                ->options(Group::pluck('name', 'id'))
                ->searchable()
                ->showOnCreating()
                ->hideWhenUpdating()
                ->hideFromDetail()
                ->hideFromIndex()
                ->required()
                ->creationRules('required', Rule::exists('groups', 'id'))
                ->fillUsing(function ($request, $model) {
                    /** @var \App\User $model */
                    $model->forceFill([
                        'default_group_id' => $request->group,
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

            Panel::make('Top Six Lenders', collect(range(0, 5))
                ->map(function (int $index) {
                    return Text::make(name: sprintf('Lender %d', $index + 1), resolveCallback: $this->getTopLenderByIndex($index))
                        ->hideFromIndex()
                        ->suggestions(Lender::pluck('name')->all())
                        ->displayUsing($this->getTopLenderByIndex($index))
                        ->fillUsing($this->storeTopLenderByIndex($index));
                })
                ->all(),
            ),

            DateTime::make('Created At')
                ->readonly()
                ->onlyOnDetail()
                ->filterable(),

            DateTime::make('Updated At')
                ->readonly()
                ->onlyOnDetail()
                ->filterable(),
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
        ];
    }

    private function getTopLenderByIndex($index): callable
    {
        return function (?string $value, UserModel $user, string $attribute) use ($index) {
            return $user->top_six_lenders[$index] ?? null;
        };
    }

    private function storeTopLenderByIndex(int $index): callable
    {
        return function (CreateResourceRequest|UpdateResourceRequest $request, UserModel $user, string $attribute, string $requestAttribute) use ($index) {
            $user->top_six_lenders = collect($user->top_six_lenders)
                ->put($index, $request->request->get($attribute) ?: '')
                ->all();
        };
    }
}
