<?php

declare(strict_types=1);

namespace App\Enablement\Actions;

use App\Enablement\Data\BrokerDetailsData;
use App\Enablement\Data\BrokerGroupData;
use App\Enablement\Data\LicenseeData;
use App\Models\Application\Application;
use App\MyCRM\MyCrm;
use RuntimeException;

class GetBrokerDetails
{
    public function __construct(protected MyCrm $mycrm) {}

    public function __invoke(Application $application): BrokerDetailsData
    {
        return self::getFromNodifi($application);
    }

    private function getFromNodifi(Application $application): BrokerDetailsData
    {
        $owner = $application->loan_writer;
        $brokerId = $application->owner?->mycrm_id;

        throw_if(
            is_null($brokerId),
            new RuntimeException("Broker ID does not exist for application {$application->id}"),
        );

        $creditLicense = $this->mycrm->onBehalfOfUser((int) $brokerId)->brokers()->license((int) $brokerId);

        return new BrokerDetailsData(
            name: $owner?->name,
            brokerGroup: new BrokerGroupData(
                name: $application->group?->name,
                fullAddress: $application->group?->address,
                creditAuthDetails: $creditLicense->isBrokerCreditRepresentative
                    ? $creditLicense->creditRepresentativeNumber
                    : $creditLicense->creditLicenseNumber,
                abn: $application->group?->abn,
                creditType: '',
                legalEntityName: $application->group?->legal_name ?: $application->group?->name,
            ),
            licensee: new LicenseeData(
                name: $creditLicense->name,
                fullAddress: $creditLicense->address,
                abn: $creditLicense->businessNumber,
                email: $creditLicense->email,
                number: $creditLicense->creditLicenseNumber,
            )
        );
    }
}
