<?php

declare(strict_types=1);

namespace App\Nova\Resources\Tenant;

use App\Enums\AuState;
use App\Enums\BrokerType;
use App\Enums\CreditLicenseSource;
use App\Enums\Crm;
use App\Enums\Platform;
use App\Models\Application as Models;
use App\Models\Application\Lender;
use App\Nova\Actions\Tenants\CreateDefaultAgreements;
use App\Nova\Resource;
use App\Rules\Abn;
use Illuminate\Support\Str;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\Email;
use Laravel\Nova\Fields\HasMany;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\URL;
use Laravel\Nova\Http\Requests\CreateResourceRequest;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Http\Requests\UpdateResourceRequest;
use Laravel\Nova\Panel;

/**
 * @mixin \App\Models\Application\Group
 */
class Group extends Resource
{
    public static $model = Models\Group::class;

    public static $title = 'name';

    public static $search = [
        'id', 'name', 'mycrm_id', 'abn', 'phone', 'email',
    ];

    /**
     * @param  \Illuminate\Database\Eloquent\Builder<\App\Models\Application\Group>  $query
     */
    public static function indexQuery(NovaRequest $request, $query)
    {
        return $query->broker();
    }

    public function title()
    {
        return "{$this->name} ({$this->slug})";
    }

    /**
     * Get the fields displayed by the resource.
     */
    public function fields(NovaRequest $request): array
    {
        return [
            ID::make()->sortable(),

            Boolean::make('Active')
                ->readonly(fn (NovaRequest $request) => $request->user()->defaultGroup->usesMyCrm() ||
                    $request->user()->defaultGroup->usesNodifiCrm()
                ),

            Text::make('Name')
                ->sortable(),

            Text::make('Slug')
                ->fillUsing(function ($request, $model, $attribute) {
                    $model->{$attribute} = Str::slug($request->input($attribute));
                })
                ->hideFromIndex()
                ->sortable(),

            Select::make('Broker Type')
                ->options(array_flip(BrokerType::options()))
                ->searchable()
                ->sortable()
                ->required()
                ->creationRules('required')
                ->updateRules('required'),

            Select::make('CRM')
                ->options(array_flip(Crm::options()))
                ->displayUsingLabels()
                ->nullable()
                ->searchable()
                ->sortable(),

            Select::make('Platform')
                ->options(array_flip(Platform::options()))
                ->displayUsingLabels()
                ->nullable()
                ->searchable()
                ->sortable(),

            Text::make('MyCRM ID')
                ->sortable(),

            URL::make('MyCRM Business Details', function (Models\Group $group) {
                return filled($group->mycrm_id)
                    ? "https://mycrm.finance/app/contact/adviser_org/{$group->mycrm_id}/0/business-details"
                    : null;
            })
                ->displayUsing(fn () => '🔗 (external)')
                ->onlyOnDetail(),

            Text::make('SMS Sender Name', 'sms_from_name')
                ->sortable(),

            Select::make('Enterprise', 'enterprise_id')
                ->nullable()
                ->filterable()
                ->options(fn () => Models\Group::enterprise()->pluck('name', 'enterprise_id')),

            Text::make('Address'),

            Text::make('Suburb'),

            Select::make('State')
                ->filterable()
                ->options(array_flip(AuState::options())),

            Text::make('Postcode'),

            Text::make('ABN')
                ->rules(new Abn()),

            Text::make('Account Name'),

            Text::make('BSB Number'),

            Text::make('Account Number'),

            Text::make('Phone'),

            Email::make('Email'),

            URL::make('Review Link'),

            Panel::make('Settings', [
                Select::make('Credit License Source')
                    ->options(array_flip(CreditLicenseSource::options()))
                    ->default(CreditLicenseSource::Default->value)
                    ->required()
                    ->creationRules('required')
                    ->updateRules('required'),

                Boolean::make(
                    name: 'Should Create Engagement?',
                    resolveCallback: function (?string $value, Models\Group $group, string $attribute) {
                        return $group->settings->shouldCreateEngagement;
                    }
                )
                    ->hideFromIndex()
                    ->fillUsing($this->storeShouldCreateEngagement()),

                Boolean::make(
                    name: 'Can Submit a Co-Pilot?',
                    resolveCallback: function (?string $value, Models\Group $group, string $attribute) {
                        return $group->settings->canSubmitCoPilot;
                    }
                )
                    ->fillUsing($this->storeCanSubmitCoPilot()),

                Boolean::make(
                    name: 'Use Co-Pilot Processing Only',
                    resolveCallback: function (?string $value, Models\Group $group, string $attribute) {
                        return $group->settings->usesCoPilotProcessing;
                    }
                )
                    ->fillUsing($this->storeUsesCoPilotProcessing())
                    ->help('When enabled, this group will only submit co-pilots for processing and get separate rates.'),

                Boolean::make(
                    name: 'Show Broker Acknowledgement?',
                    resolveCallback: function (?string $value, Models\Group $group, string $attribute) {
                        return $group->settings->showBrokerAcknowledgement;
                    }
                )
                    ->fillUsing($this->storeShowBrokerAcknowledgement()),

                ...collect(range(0, 5))
                    ->map(function (int $index) {
                        return Text::make(name: sprintf('Top Lender %d', $index + 1), resolveCallback: $this->getTopLenderByIndex($index))
                            ->hideFromIndex()
                            ->suggestions(fn () => Lender::pluck('name')->all())
                            ->displayUsing($this->getTopLenderByIndex($index))
                            ->fillUsing($this->storeTopLenderByIndex($index));
                    }),
            ]),

            HasMany::make('Users'),

            HasMany::make('Lenders')
                ->hideWhenCreating()
                ->hideWhenUpdating(),

            HasMany::make('ReferralHubAgreements', 'agreements', ReferralHubAgreement::class)
                ->hideWhenCreating()
                ->hideWhenUpdating(),

            HasMany::make('Platform Domains')->hideWhenCreating(),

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
            resolve(CreateDefaultAgreements::class),
        ];
    }

    private function getTopLenderByIndex($index): callable
    {
        return function (?string $value, Models\Group $group, string $attribute) use ($index) {
            return $group->settings->lenders->topSix[$index] ?? null;
        };
    }

    private function storeTopLenderByIndex(int $index): callable
    {
        return function (CreateResourceRequest|UpdateResourceRequest $request, Models\Group $group, string $attribute, string $requestAttribute) use ($index) {
            $group->settings->lenders->topSix[$index] = $request->request->get($attribute);
        };
    }

    private function storeShouldCreateEngagement(): callable
    {
        return function (CreateResourceRequest|UpdateResourceRequest $request, Models\Group $group, string $attribute, string $requestAttribute) {
            $group->settings->shouldCreateEngagement = $request->boolean($attribute);
        };
    }

    private function storeCanSubmitCoPilot(): callable
    {
        return function (CreateResourceRequest|UpdateResourceRequest $request, Models\Group $group, string $attribute, string $requestAttribute) {
            $group->settings->canSubmitCoPilot = $request->boolean($attribute);
        };
    }

    private function storeUsesCoPilotProcessing(): callable
    {
        return function (CreateResourceRequest|UpdateResourceRequest $request, Models\Group $group, string $attribute, string $requestAttribute) {
            $group->settings->usesCoPilotProcessing = $request->boolean($attribute);
        };
    }

    private function storeShowBrokerAcknowledgement(): callable
    {
        return function (CreateResourceRequest|UpdateResourceRequest $request, Models\Group $group, string $attribute, string $requestAttribute) {
            $group->settings->showBrokerAcknowledgement = $request->boolean($attribute);
        };
    }
}
