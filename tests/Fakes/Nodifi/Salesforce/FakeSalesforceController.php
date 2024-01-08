<?php

namespace Tests\Fakes\Nodifi\Salesforce;

use App\Http\Controllers\EmailController;
use App\Models\Application\Application;
use App\Nodifi\SalesforcePush;
use Illuminate\Support\Str;

class FakeSalesforceController extends SalesforcePush
{
    public static bool $success;

    public static bool $newApp;

    public static int $leadLoanAmount;

    public function __construct($success, $newApp = true, $leadLoanAmount = 32000)
    {
        self::$success = $success;
        self::$newApp = $newApp;
        self::$leadLoanAmount = $leadLoanAmount;
    }

    public static function fetchConvertedOpportunityId($lead_id)
    {
        if (! self::$success) {
            return null;
        }

        return 'xxxx';
    }

    public static function insertSalesforceObj(string $sf_object, array $lead_data, ?Application $application = null)
    {
        if (! self::$success) {
            return ['error' => "Failed to submit the {$sf_object} application."];
        }

        if ($sf_object == 'File_Note__c' && Str::contains($lead_data['Body__c'], ['Your Name:'])) {
            return $lead_data['Body__c'];
        }

        return "fake-sf-{$sf_object}-id-{$application->id}";
    }

    public static function updateSalesforceObj(string $sf_object, array $lead_data, ?Application $application = null)
    {
        return "fake-sf-{$sf_object}-id";
    }

    public static function fetchLeadEnquiryNumber()
    {
        return 'fake-enquiry-number';
    }

    public static function fetchCaseApplicationNumber()
    {
        return 'fake-case-number';
    }

    public static function fetchOppNumber()
    {
        return 'fake-opp-number';
    }

    public static function fetchCase($data)
    {
    }

    public static function fetchLead($data)
    {
        if (! isset($data['Lead_Loan_Amount__c'])) {
            return null;
        }

        if (($data['Lead_Loan_Amount__c'] != self::$leadLoanAmount) || self::$newApp) {
            return null;
        }

        return 'fake-lead-number';
    }

    public static function fetchOpportunity($data)
    {
        return [
            [
                'Id' => 'fake-sf-Opportunity-id',
            ],
        ];
    }

    public static function fetchBrokerContactById(string $username): array
    {
        return [
            (object) [
                'Id' => 420,
                'Contact_Email1__c' => "{$username}@nodifi.test",
                'Partner_Name__c' => 'Testy Test',
                'Contact_First_Name__c' => 'Testy',
                'Contact_Last_Name__c' => 'Test',
                'Contact_Mobile1__c' => '0400000000',
                'Nodifi_Tenancy__c' => 'Nodifi Test',
                'Nodifi_User_Role__c' => 'Tester',
                'Partner__c' => 'Nodifi Partner',
                'Associated_Account__c' => 'Nodifi Associate',
                'Active__c' => 1,
                'Partner_Contact_Reference_Number1__c' => 'TEST123',
                'Credit_Rep_or_Employee__c' => null,
                'ACR_Number__c' => null,
                'Relationship_Type__c' => null,
            ],
        ];
    }

    public static function fetchReferralCompanyContactById(int $id): array
    {
        return [
            (object) [
                'Id' => $id,
                'Contact_Email1__c' => "{$id}.company@nodifi.test",
                'Partner_Name__c' => 'Test Company',
                'Contact_First_Name__c' => 'Test',
                'Contact_Last_Name__c' => 'Company-Contact',
                'Contact_Mobile1__c' => '0400000000',
                'Nodifi_Tenancy__c' => 'Nodifi Test',
                'Nodifi_User_Role__c' => 'Tester',
                'Partner__c' => 'Nodifi Partner',
                'Associated_Account__c' => 'Nodifi Associate',
                'Active__c' => 1,
                'Partner_Contact_Reference_Number1__c' => 'TEST123',
                'Credit_Rep_or_Employee__c' => null,
                'ACR_Number__c' => null,
                'Relationship_Type__c' => null,
            ],
        ];
    }

    public static function fetchAccountById($sf_account_name_id): array
    {
        return [
            (object) [
                'Name' => 'Testy Test',
                'FirstName' => 'Testy',
                'LastName' => 'Test',
            ],
        ];
    }

    public static function fetchPartnerById($partner_id): array
    {
        return [
            (object) [
                'Id' => $partner_id,
                'Name' => 'Test Partner',
                'Legal_Entity_Name__c' => 'Test Partner Pty Ltd',
                'Full_Address__c' => '1/262 Marion Road, Netley SA 5037',
                'Credit_Authority_Type__c' => 'Yes',
                'Credit_Authority_Number__c' => 'CAN123',
                'Partner_ABN1__c' => '12345678901',
                'Licensee__c' => 'Yes',
                'Licensee_Name__c' => 'Test Partner',
                'Licensee_Full_Address__c' => '1/262 Marion Road, Netley SA 5037',
                'Licensee_ACL__c' => 'Test License Number',
                'Licensee_ABN__c' => null,
                'Licensee_Email__c' => null,
                'BrandingColour_Primary__c' => null,
                'LogoURL__c' => null,
            ],
        ];
    }

    public static function sendEmailSFError($error, $action)
    {
        $env = ucfirst(config('app.env'));

        $emailData = [
            'to' => 'send-fake-email@test.com',
            'subject' => $env.' - '.getCurrentTenant().' - '.$action.' Salesforce Data Error',
            'body' => self::getErrorPushtoSF((object) $error),
            'template' => 'emails/templates/bits/error-sf-push',
        ];

        $email = new EmailController((object) $emailData);
        $email->sendMail();
    }

    public static function fetchOpportunityById(string $opportunityId): array
    {
        return [
            (object) [
                'Owner' => [
                    'Email' => 'Oppowner@pgatest.com',
                ],
            ],
        ];
    }

    public function __call($name, $arguments)
    {
        return [
            new class
            {
                public function __get($name)
                {
                    return '';
                }
            },
        ];
    }
}
