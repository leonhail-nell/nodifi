<?php

declare(strict_types=1);

namespace App\Nova\Resources\Tenant;

use App\Models\Application\UserSetting as UserSettingModel;
use App\Nova\Resource;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\FormData;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Panel;

class UserSetting extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<UserSettingModel>
     */
    public static $model = UserSettingModel::class;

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
    public static $search = [];

    /**
     * Get the fields displayed by the resource.
     */
    public function fields(NovaRequest $request): array
    {
        return [
            Panel::make('Introducer', [
                Boolean::make('Introducer'),
                Boolean::make('Introducer Support'),
            ])->help('Setting/not setting these fields will cause other fields to set/not set automatically on updating.'),

            Boolean::make('Enabled', 'b2b')->help('User has access to the platform'),
            Boolean::make('Bid', 'bid')->help('Is the user subject to best interest duty?'),
            Boolean::make('Assister', 'assister')->help('User is an assister'),
            Boolean::make('Locked Rate', 'locked_rate')->help('Locked rate for user'),

            Number::make('Locked Discount Rate', 'locked_discount')
                ->hide()
                ->resolveUsing(fn () => number_format($this->resource?->getAttribute('locked_discount') ?: 0, 2, '.', ''))
                ->dependsOn(
                    ['locked_rate'],
                    function (Number $field, NovaRequest $request, FormData $formData) {
                        if ($formData->boolean('locked_rate')) {
                            $field->show()
                                ->rules(['required'])
                                ->min(0)->max(2)->step(0.01);
                        }
                    }
                )
                ->help('Locked discount rate for user'),

            Boolean::make('Submit Own Applications', 'can_submit_app_own')->help('Can this user submit their own applications?'),
            Boolean::make('Submit Others Applications', 'can_submit_app_others')->help('Can this user submit others applications?'),
            Boolean::make('Can access own applications', 'can_select_app_owner_own'),
            Boolean::make('Can acesss other applications', 'can_select_app_owner_others'),
            Boolean::make('Attach to Users on Create', 'attach_to_users_on_applications_created'),
            Boolean::make('Attach To Users on Update', 'attach_to_users_on_applications_updated'),
            Boolean::make('Access Commercial Business Funding', 'can_select_app_commercial_funding'),
            Boolean::make('Access Commercial Asset Application', 'can_select_app_commercial_asset'),
            Boolean::make('Access Personal Loan', 'can_select_app_consumer_personal'),
            Boolean::make('Access Consumer Asset Application', 'can_select_app_consumer_asset'),
            Boolean::make('Access Scenario', 'can_select_scenario'),
            Boolean::make('Access Tick N Flick', 'can_select_tnf'),
            Boolean::make('Access Quote', 'can_select_quote'),
            Boolean::make('Access Applications', 'can_select_application'),
            Boolean::make('Access Application Inspector', 'can_select_app_inspector')->help('Can this user access the app inspector?'),
            Boolean::make('Access Application Forms', 'can_use_application_forms')->help('Can this user access the application forms (written in React)?'),
            Boolean::make('Can Select Integrations', 'can_select_integrations')->help('Does this user have access to integrations?'),
            Boolean::make('Asset Broker', 'asset_broker')->help('Is the user an asset broker?'),
            Boolean::make('Show on Websites', 'show_on_website')->help('Should this user to be displayed on broker websites?'),
            Boolean::make('Can Execute Referral Hub Agreements', 'can_execute_referral_hub_agreement')->help('Does this user have access to approve referral hub agreements?'),

            Number::make('API Rate Limit')
                ->help('Please contact a member of the engineering team to get this value updated.')
                ->showOnDetail()
                ->hideWhenCreating()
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
