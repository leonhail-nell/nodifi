<?php

declare(strict_types=1);

namespace App\Enablement\Actions;

use App\Enablement\Data\CreditGuideData;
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

    public function __invoke(User $loanWriter): CreditGuideData
    {
        abort_if(
            is_null($loanWriter->mycrm_id),
            Response::HTTP_INTERNAL_SERVER_ERROR,
            'Loan writer does not have a MyCRM ID'
        );

        $connector = MyCRMConnector::onBehalfOfUser($myCrmId = $loanWriter->mycrm_id);
        $creditLicense = $connector->creditLicense()->get((int) $myCrmId);

        $licenseTopLendersResponse = $connector->topLenders()->get((int) $myCrmId);
        $licenseTopLenders = $licenseTopLendersResponse->licenseeInfo->topLenderList;

        $this->validate($creditLicense, $licenseTopLenders, $loanWriter);

        /** @var \App\Models\Application\Group $group */
        $group = $loanWriter->defaultGroup;
        $groupTopSix = $group->settings->lenders->topSix;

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
            licenseeLender1: $licenseTopLenders[0]?->lenderName,
            licenseeLender2: $licenseTopLenders[1]?->lenderName,
            licenseeLender3: $licenseTopLenders[2]?->lenderName,
            licenseeLender4: $licenseTopLenders[3]?->lenderName,
            licenseeLender5: $licenseTopLenders[4]?->lenderName,
            licenseeLender6: $licenseTopLenders[5]?->lenderName,
            creditRepName: $group->name,
            creditRepAbn: $group->abn,
            creditRepCrn: $creditLicense->orgCreditRepresentativeNumber,
            creditRepPhone: $group->phone,
            creditRepAddressLine1: $group->address,
            creditRepAddressLine2: $group->formatAddressLocality(),
            creditRepEmployeeName: $loanWriter->name,
            creditRepEmployeeAbn: $loanWriter->contractor_abn,
            creditRepEmployeeCrn: $creditLicense->creditRepresentativeNumber,
            creditRepEmployeePhone: $loanWriter->phone,
            creditRepEmployeeEmail: $loanWriter->email,
            creditRepLender1: $groupTopSix[0] ?? null,
            creditRepLender2: $groupTopSix[1] ?? null,
            creditRepLender3: $groupTopSix[2] ?? null,
            creditRepLender4: $groupTopSix[3] ?? null,
            creditRepLender5: $groupTopSix[4] ?? null,
            creditRepLender6: $groupTopSix[5] ?? null,
        );
    }

    private function validate(CreditLicense $creditLicense, Collection $topSixLenders, User $loanWriter): void
    {
        $missingFields = collect(self::REQUIRED_LICENSEE_FIELDS)
            ->filter(fn ($value, $key) => empty($creditLicense->$key));

        if ($missingFields->isNotEmpty() || $topSixLenders->isEmpty()) {
            Log::error('Missing required licensee data.', [
                'mycrm_id' => $loanWriter->mycrm_id,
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
