<?php

declare(strict_types=1);

namespace App\ReferralHubs\Actions\Agreement;

use App\Enums\BrokerType;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\MyCRM\MyCrm;
use App\ReferralHubs\Rules\Ruleset;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Validator;
use RuntimeException;

class GetDataForReferralHubAgreementTerms
{
    public function __construct(protected MyCrm $mycrm) {}

    /**
     * @throws \RuntimeException
     */
    public function __invoke(ReferralHub $broker, Group $referrer): array
    {
        throw_if(
            /** @var \App\User|null $primaryBroker */
            is_null($primaryBroker = $broker->group->referralAgreementExecutors()->first()),
            new RuntimeException(sprintf('Referral Hub Group `%s` does not have a primary broker to look up credit license information', $broker->id))
        );

        $creditLicense = $broker->group->requiresCreditLicenseChecks()
            ? Cache::remember('credit-license-'.$primaryBroker->mycrm_id, 300, function () use ($primaryBroker) {
                return $this->mycrm->onBehalfOfUser((int) $primaryBroker->mycrm_id)
                    ->brokers()
                    ->license((int) $primaryBroker->mycrm_id);
            })
            : null;

        $data = [
            'currentDate' => Date::now()->format('d/m/Y'),
            'requiresCreditLicenseChecks' => $broker->group->requiresCreditLicenseChecks(),
            'referralHubEntityName' => $broker->group->name,
            'referralHubAbn' => $broker->group->abn,
            'referralHubAddress' => $broker->group->formatAddressLocality(),
            'referralHubEmailAddress' => $broker->group->email,
            'referralHubState' => $broker->group->state?->full(),
            'isReferralHubCreditLicenseHolder' => $creditLicense ? ! $creditLicense->isOrgCreditRepresentative : null,
            'referrerEntityName' => $referrer->name,
            'referrerLegalName' => $referrer->legal_name ?: $referrer->name,
            'referrerAbn' => $referrer->abn,
            'referrerAddress' => $referrer->formatAddressLocality(),
            'referrerEmail' => $referrer->email ?: $referrer->referralAgreementExecutorEmailAddresses()
                ->pluck('address')
                ->first(),
            'referrerBusiness' => $this->formatReferrersBusiness($referrer->broker_type),
        ];

        return Validator::make($data, Ruleset::agreement())->validate();
    }

    private function formatReferrersBusiness(BrokerType $brokerType): string
    {
        return match ($brokerType) {
            BrokerType::MortgageBroker => 'mortgage broking business',
            BrokerType::FinanceBroker => 'finance broking business',
            BrokerType::CarDealer => 'car dealership',
            BrokerType::Other => 'business',
        };
    }
}
