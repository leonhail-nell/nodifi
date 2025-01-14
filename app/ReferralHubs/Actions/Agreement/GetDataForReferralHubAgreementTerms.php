<?php

declare(strict_types=1);

namespace App\ReferralHubs\Actions\Agreement;

use App\Enums\BrokerType;
use App\Models\Application\Group;
use App\MyCRM\Connector\MyCRMConnector;
use App\ReferralHubs\Rules\Ruleset;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Validator;
use RuntimeException;

class GetDataForReferralHubAgreementTerms
{
    /**
     * @throws \RuntimeException
     */
    public function __invoke(Group $broker, Group $referrer): array
    {
        throw_if(
            /** @var \App\User|null $primaryBroker */
            is_null($primaryBroker = $broker->referralAgreementExecutors()->first()),
            new RuntimeException(sprintf('Referral Hub Group `%s` does not have a primary broker to look up credit license information', $broker->id))
        );

        $creditLicense = Cache::remember('credit-license-'.$primaryBroker->mycrm_id, 300, function () use ($primaryBroker) {
            return MyCRMConnector::onBehalfOfUser($primaryBroker->mycrm_id)
                ->creditLicense()
                ->get((int) $primaryBroker->mycrm_id);
        });

        $data = [
            'currentDate' => Date::now()->format('d/m/Y'),
            'referralHubEntityName' => $broker->name,
            'referralHubAbn' => $broker->abn,
            'referralHubAddress' => $broker->formatAddressLocality(),
            'referralHubEmailAddress' => $broker->email,
            'referralHubState' => $broker->state?->full(),
            'isReferralHubCreditLicenseHolder' => ! $creditLicense->isOrgCreditRepresentative,
            'referralHubCreditRepNumber' => $creditLicense->orgCreditRepresentativeNumber,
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
