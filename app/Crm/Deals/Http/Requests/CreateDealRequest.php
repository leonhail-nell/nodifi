<?php

declare(strict_types=1);

namespace App\Crm\Deals\Http\Requests;

use App\Enums\Applications\ApplicationFormType;
use App\Enums\Applications\ProductType;
use App\Enums\Leads\Purpose;
use App\Enums\Leads\Source;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Rules\UserAccessible;
use App\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class CreateDealRequest extends FormRequest
{
    public function __construct(private UserAccessible $userAccessible) {}

    public function rules(): array
    {
        $owningBrokerGroupId = $this->authenticatedUser()->defaultGroupOrFail()->id;

        return [
            'assignTo' => [
                'required',
                'string',
                Rule::exists(User::class, 'id'),
                $this->userAccessible,
            ],
            'applicationType' => [
                'required',
                Rule::enum(ApplicationFormType::class),
            ],
            'isForBusiness' => [
                'required_if:applicationType,individual',
                'exclude_if:applicationType,commercial,business',
                'boolean',
            ],
            'productType' => [
                'nullable',
                'required_if:applicationType,individual,business',
                'exclude_if:applicationType,commercial',
                Rule::enum(ProductType::class),
                Rule::in(ProductType::validFor(
                    applicationFormType: $type = $this->enum('applicationType', ApplicationFormType::class),
                    isForBusinessUse: $type === ApplicationFormType::Business || $this->boolean('isForBusiness')
                )),
            ],
            'individualApplicantId' => [
                'string',
                'required_without:organisationApplicantId',
                'prohibits:organisationApplicantId',
                Rule::exists(Individual::class, 'id')
                    ->where('owning_broker_group_id', $owningBrokerGroupId),
            ],
            'organisationApplicantId' => [
                'string',
                'required_without:individualApplicantId',
                'prohibits:individualApplicantId',
                Rule::exists(Organisation::class, 'id')
                    ->where('owning_broker_group_id', $owningBrokerGroupId),
            ],
            'lead' => [
                'nullable',
                'array',
            ],
            'lead.source' => [
                'nullable',
                Rule::enum(Source::class),
            ],
            'lead.amount' => [
                'nullable',
                'integer',
                'min:0',
            ],
            'lead.purpose' => [
                'nullable',
                Rule::enum(Purpose::class),
            ],
            'lead.introducerGroupId' => [
                'nullable',
                Rule::requiredIf(in_array($this->input('lead.source'), [
                    Source::ReferralPrivateIntroducer->value,
                    Source::ReferralAssetFinanceExchange->value,
                ])),
                'string',
                Rule::exists(Group::class, 'id'),
            ],
            'lead.introducerUserId' => [
                'nullable',
                Rule::requiredIf(in_array($this->input('lead.source'), [
                    Source::ReferralPrivateIntroducer->value,
                    Source::ReferralAssetFinanceExchange->value,
                ])),
                'string',
                Rule::exists(User::class, 'id'),
            ],
            'lead.introducerSupportUserId' => [
                'nullable',
                'string',
                Rule::exists(User::class, 'id'),
            ],
            'lead.notes' => [
                'nullable',
                'string',
            ],
        ];
    }
}
