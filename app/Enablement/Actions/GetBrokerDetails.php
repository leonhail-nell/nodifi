<?php

declare(strict_types=1);

namespace App\Enablement\Actions;

use App;
use App\Enablement\Data\BrokerDetailsData;
use App\Enablement\Data\BrokerGroupData;
use App\Enablement\Data\LicenseeData;
use App\Features\DocumentDataViaMyCRM;
use App\Http\Controllers\SalesforceDataController;
use App\Models\Application\Application;
use App\MyCRM\MyCrm;
use App\Nodifi\Salesforce\SalesforceException;
use Exception;
use Feature;
use RuntimeException;

class GetBrokerDetails
{
    public function __construct(protected MyCrm $mycrm) {}

    public function __invoke(Application $application): BrokerDetailsData
    {
        return Feature::for($application->loan_writer)->active(DocumentDataViaMyCRM::class)
            ? self::getFromNodifi($application)
            : self::getFromSalesforce($application);
    }

    private function getFromSalesforce(Application $application): BrokerDetailsData
    {
        $brokerId = self::getBrokerId($application);
        $salesforce = App::make(SalesforceDataController::class);

        $brokerData = $salesforce->fetchReferralCompanyContactById($brokerId);
        $broker = $brokerData[0] ?? null;

        throw_if(
            empty($broker) || empty($broker?->Partner__c),
            new RuntimeException("Broker data not found for application {$application->id}"),
        );

        $partnerData = $salesforce->fetchPartnerById($broker->Partner__c);
        $partner = $partnerData[0] ?? null;

        return new BrokerDetailsData(
            name: ($broker->Contact_First_Name__c ?? '').($broker->Contact_Last_Name__c ?? ''),
            brokerGroup: new BrokerGroupData(
                name: $partner->Name ?? null,
                fullAddress: $partner->Full_Address__c ?? null,
                creditAuthDetails: isset($broker->Credit_Rep_or_Employee__c) && $broker->Credit_Rep_or_Employee__c == 'Employee'
                    ? $partner->Credit_Authority_Number__c ?? null
                    : $broker->ACR_Number__c ?? null,
                abn: $partner->Partner_ABN1__c ?? null,
                creditType: $partner->Credit_Authority_Type__c ?? null,
                legalEntityName: $partner->Legal_Entity_Name__c
                    ? $salesforce->fetchLegalEntityName($partner->Legal_Entity_Name__c)[0]->Name ?? null
                    : null,
            ),
            licensee: new LicenseeData(
                name: $partner->Licensee_Name__c ?? null,
                fullAddress: $partner->Licensee_Full_Address__c ?? null,
                abn: $partner->Licensee_ABN__c ?? null,
                email: $partner->Licensee_Email__c ?? null,
                number: $partner->Licensee_ACL__c ?? null,
            )
        );
    }

    private function getBrokerId($application)
    {
        $user = $application->owner()->first();

        try {
            $salesforce = App::make(SalesforceDataController::class);

            $broker = $salesforce::fetchBrokerContactById($user->username);

            $brokerId = $broker[0]->Id;

            return $brokerId;
        } catch (Exception $e) {
            throw SalesforceException::relationshipNotFound();
        }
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
