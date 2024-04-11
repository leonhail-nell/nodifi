<?php

declare(strict_types=1);

namespace App\Documents;

use App\Documents\Contracts\CanGeneratePdf;
use App\Documents\Contracts\Document;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Models\Salesforce\Partner;
use App\Models\Salesforce\Relationship;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Storage;

class CreditGuideAndQuote implements Document, CanGeneratePdf
{
    use DefaultPdfGenerator;

    public function __construct(
        private Application $application,
        private Person|Business $applicant,
        private Relationship $user,
        private Partner $partner,
    ) {
    }

    public function pdfTemplate(): string
    {
        return 'pdf.credit-guide-and-quote';
    }

    public function name(): string
    {
        return sprintf(
            'Credit Guide and Quote for Application %s and Applicant %s',
            $this->application->applicationName(),
            $this->applicant->name()
        );
    }

    public function data(): array
    {
        return [
            'logoPath' => $this->application->group->settings->theme->logoPath
                ? Storage::path($this->application->group->settings->theme->logoPath)
                : resource_path('/img/logos/lmgaf.png'),
            'currentDate' => Date::now()->format('d-m-Y'),
            'customerName' => $this->applicant->name(),
            'partnerIsCreditRep' => $this->partner->isCreditRepresentitive(),
            'partnerIsLicensee' => $this->partner->isCreditLicensee(),
            'userIsCreditRep' => $this->user->isCreditRepresentitive(),
            'userIsEmployee' => $this->user->isEmployee(),
            'idrPhone' => $this->partner->idrPhone(),
            'idrEmail' => $this->partner->idrEmail(),
            'licenseeName' => $this->partner->licenseeName(),
            'licenseeAbn' => $this->partner->licenseeAbn(),
            'licenseeAcl' => $this->partner->licenseeAcl(),
            'licenseePhone' => $this->partner->licenseePhone(),
            'licenseeAddress' => $this->partner->licenseeFullAddress(),
            'licenseeLender1' => $this->partner->licenseeLender1(),
            'licenseeLender2' => $this->partner->licenseeLender2(),
            'licenseeLender3' => $this->partner->licenseeLender3(),
            'licenseeLender4' => $this->partner->licenseeLender4(),
            'licenseeLender5' => $this->partner->licenseeLender5(),
            'licenseeLender6' => $this->partner->licenseeLender6(),
            'creditRepName' => $this->partner->Legal_Entity_Name_Text__c,
            'creditRepAbn' => $this->partner->Partner_ABN1__c,
            'creditRepCrn' => $this->partner->Credit_Authority_Number__c,
            'creditRepPhone' => $this->partner->Partner_Phone__c,
            'creditRepAddressLine1' => $this->partner->InvTo_Address_L1__c,
            'creditRepAddressLine2' => $this->partner->InvTo_Address_L2__c,
            'creditRepEmployeeName' => $this->user->Contact_Name__c,
            'creditRepEmployeeAbn' => $this->user->Contractor_ABN__c,
            'creditRepEmployeeCrn' => $this->user->ACR_Number__c,
            'creditRepEmployeePhone' => $this->user->Contact_Mobile1__c,
            'creditRepEmployeeEmail' => $this->user->Contact_Email1__c,
            'creditRepLender1' => $this->partner->Top_6_Lender_1__c,
            'creditRepLender2' => $this->partner->Top_6_Lender_2__c,
            'creditRepLender3' => $this->partner->Top_6_Lender_3__c,
            'creditRepLender4' => $this->partner->Top_6_Lender_4__c,
            'creditRepLender5' => $this->partner->Top_6_Lender_5__c,
            'creditRepLender6' => $this->partner->Top_6_Lender_6__c,
        ];
    }
}
