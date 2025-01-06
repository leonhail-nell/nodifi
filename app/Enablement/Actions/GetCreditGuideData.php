<?php

declare(strict_types=1);

namespace App\Enablement\Actions;

use App\Enablement\Data\CreditGuideData;
use App\Models\Application\Application;
use App\MyCRM\Connector\MyCRMConnector;
use App\MyCRM\Data\CreditLicense;
use App\User;
use Date;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class GetCreditGuideData
{
    private const REQUIRED_LICENSEE_FIELDS = [
        'idrPhone' => 'IDR Phone',
        'idrEmail' => 'IDR Email',
        'name' => 'Licensee Name',
        'businessNumber' => 'Licensee ABN',
        'creditLicenseNumber' => 'Licensee ACL',
        'phone' => 'Licensee Phone',
        'address' => 'Licensee Address',
    ];

    public function __invoke(Application $application, User $loanWriter): CreditGuideData
    {
        abort_if(
            is_null($loanWriter->mycrm_id),
            Response::HTTP_INTERNAL_SERVER_ERROR,
            'Loan writer does not have a MyCRM ID'
        );

        $connector = MyCRMConnector::onBehalfOfUser($myCrmId = $loanWriter->mycrm_id);
        $creditLicense = $connector->creditLicense()->get((int) $myCrmId);

        $topLenders = $connector->topLenders()->get((int) $myCrmId);
        $licenseeLenders = $topLenders->licenseeInfo->topLenderList;

        $this->validateLicenseeData($creditLicense, $licenseeLenders, $application);

        /** @var User $creditRepEmployee */
        $creditRepEmployee = $application->loan_writer;

        /** @var \App\Models\Application\Group $creditRep */
        $creditRep = $creditRepEmployee->defaultGroup;
        $creditRepLenders = $creditRep->settings->lenders->topSix;

        return new CreditGuideData(
            currentDate: Date::now()->format('d-m-Y'),
            customerName: 'Customer Name',
            partnerIsCreditRep: $creditLicense->isOrgCreditRepresentative,
            userIsCreditRep: $creditLicense->isBrokerCreditRepresentative,
            idrPhone: $creditLicense->idrPhone,
            idrEmail: $creditLicense->idrEmail,
            licenseeName: $creditLicense->name,
            licenseeAbn: $creditLicense->businessNumber,
            licenseeAcl: $creditLicense->creditLicenseNumber,
            licenseePhone: $creditLicense->phone,
            licenseeAddress: $creditLicense->address,
            licenseeLender1: $licenseeLenders[0]?->lenderName,
            licenseeLender2: $licenseeLenders[1]?->lenderName,
            licenseeLender3: $licenseeLenders[2]?->lenderName,
            licenseeLender4: $licenseeLenders[3]?->lenderName,
            licenseeLender5: $licenseeLenders[4]?->lenderName,
            licenseeLender6: $licenseeLenders[5]?->lenderName,
            creditRepName: $creditRep->name,
            creditRepAbn: $creditRep->abn,
            creditRepCrn: $creditLicense->orgCreditRepresentativeNumber,
            creditRepPhone: $creditRep->phone,
            creditRepAddressLine1: $creditRep->address,
            creditRepAddressLine2: $creditRep->formatAddressLocality(),
            creditRepEmployeeName: $creditRepEmployee->name,
            creditRepEmployeeAbn: $creditRepEmployee->contractor_abn,
            creditRepEmployeeCrn: $creditLicense->creditRepresentativeNumber,
            creditRepEmployeePhone: $creditRepEmployee->phone,
            creditRepEmployeeEmail: $creditRepEmployee->email,
            creditRepLender1: $creditRepLenders[0] ?? null,
            creditRepLender2: $creditRepLenders[1] ?? null,
            creditRepLender3: $creditRepLenders[2] ?? null,
            creditRepLender4: $creditRepLenders[3] ?? null,
            creditRepLender5: $creditRepLenders[4] ?? null,
            creditRepLender6: $creditRepLenders[5] ?? null,
        );
    }

    private function validateLicenseeData(CreditLicense $creditLicense, Collection $topSixLenders, Application $application): void
    {
        $missingFields = collect(self::REQUIRED_LICENSEE_FIELDS)
            ->filter(fn ($value, $key) => empty($creditLicense->$key));

        if ($missingFields->isNotEmpty() || $topSixLenders->isEmpty()) {
            Log::error('Missing required licensee data.', [
                'application_id' => $application->guid,
                'mycrm_id' => $application->loan_writer?->mycrm_id,
                'licensee_data' => [
                    'name' => $creditLicense->name,
                    'abn' => $creditLicense->businessNumber,
                    'acl' => $creditLicense->creditLicenseNumber,
                    'phone' => $creditLicense->phone,
                    'address' => $creditLicense->address,
                    'idrPhone' => $creditLicense->idrPhone,
                    'idrEmail' => $creditLicense->idrEmail,
                    'licenseeLender1' => $topSixLenders[0]?->lenderName ?? null,
                    'licenseeLender2' => $topSixLenders[1]?->lenderName ?? null,
                    'licenseeLender3' => $topSixLenders[2]?->lenderName ?? null,
                    'licenseeLender4' => $topSixLenders[3]?->lenderName ?? null,
                    'licenseeLender5' => $topSixLenders[4]?->lenderName ?? null,
                    'licenseeLender6' => $topSixLenders[5]?->lenderName ?? null,
                ],
            ]);

            throw new RuntimeException(
                'Missing required licensee data.'
            );
        }
    }
}
