<?php

namespace App\Http\Controllers;

use App\Http\Helpers\DataHelpers;
use App\Models\Application\Application;
use App\Nodifi\Facades\SalesforceFacade;
use App\Traits\EmailData;
use App\User;
use Exception;
use Illuminate\Support\Facades\Log;

ini_set('soap.wsdl_cache_enabled', 0);

class SalesforceDataController extends Controller
{
    use EmailData;

    public static function fetchConvertedOpportunityId($lead_id)
    {
        $query_input_data = [
            'object' => 'Lead',
            'fields_list' => [
                'converted_opp_id' => 'ConvertedOpportunityId',
            ],
            'conditions' => [
                "Id = '".$lead_id."'",
                'ConvertedOpportunityId != null',
            ],
        ];

        $result = self::tryFetchData($query_input_data);

        if ($result) {
            return $result[0]->ConvertedOpportunityId;
        }
    }

    public static function fetchLead($data)
    {
        $data = DataHelpers::sanitizeNames($data);

        if (isset($data['Introducer__c'])) {
            $condition = [
                "FirstName      = '".$data['FirstName']."'",
                "LastName       = '".$data['LastName']."'",
                "MobilePhone    = '".$data['MobilePhone']."'",
                "Email          = '".$data['Email']."'",
                "Channel__c     = '".$data['Channel__c']."'",
                "Status        != 'Closed'",
                "Introducer__c  = '".$data['Introducer__c']."'",
            ];
        } else {
            $condition = [
                "FirstName      = '".$data['FirstName']."'",
                "LastName       = '".$data['LastName']."'",
                "MobilePhone    = '".$data['MobilePhone']."'",
                "Email          = '".$data['Email']."'",
                "Channel__c     = '".$data['Channel__c']."'",
                "Status        != 'Closed'",
            ];
        }

        if ($data['Lead_Loan_Amount__c'] != 0) {
            array_push($condition, "Lead_Loan_Amount__c  = {$data['Lead_Loan_Amount__c']}");
        }

        $query_input_data = [
            'object' => 'Lead',
            'fields_list' => [
                'id' => 'Id',
            ],
            'conditions' => $condition,
        ];

        $result = self::tryFetchData($query_input_data);

        if ($result) {
            return $result[0]->Id;
        }
    }

    public static function fetchFileNoteBody($lead_id)
    {
        $query_input_data = [
            'object' => 'File_Note__c',
            'fields_list' => [
                'Id' => 'Id',
                'body' => 'Body__c',
            ],
            'conditions' => [
                "Lead__c  = '{$lead_id}'",
            ],
        ];

        $result = self::tryFetchData($query_input_data);

        if ($result) {
            return $result[0];
        }
    }

    public static function fetchLeadEnquiryNumber($lead_id)
    {
        $query_input_data = [
            'object' => 'Lead',
            'fields_list' => [
                'enquiry_number' => 'Enquiry_Number__c',
            ],
            'conditions' => [
                "Id  = '{$lead_id}'",
            ],
        ];

        $result = self::tryFetchData($query_input_data);

        if ($result) {
            return $result[0]->Enquiry_Number__c;
        }
    }

    public static function fetchOppNumber(string $opp_id): ?string
    {
        $query_input_data = [
            'object' => 'Opportunity',
            'fields_list' => [
                'enquiry_number' => 'Opportunity_Number__c',
            ],
            'conditions' => [
                "Id  = '{$opp_id}'",
            ],
        ];

        $result = self::tryFetchData($query_input_data);

        return data_get($result, '0.Opportunity_Number__c');
    }

    public static function fetchCaseApplicationNumber($case_id)
    {
        $query_input_data = [
            'object' => 'Case',
            'fields_list' => [
                'application_number' => 'Application_Name__r.Name',
            ],
            'conditions' => [
                "Id  = '{$case_id}'",
            ],
        ];

        $result = self::tryFetchData($query_input_data);

        if ($result) {
            return $result[0]->Application_Name__r->Name;
        }
    }

    public static function fetchVisaSubClass($visa)
    {
        $query_input_data = [
            'object' => 'Visa__c',
            'fields_list' => [
                'id' => 'Id',
            ],
            'conditions' => [
                "Name  = '{$visa}'",
            ],
        ];

        $result = self::tryFetchData($query_input_data);

        if ($result) {
            return $result[0]->Id;
        }
    }

    public static function fetchLocation($attributes)
    {
        $loc = $attributes['postcode'].'-'.$attributes['suburb'];

        $query_input_data = [
            'object' => 'Location__c',
            'fields_list' => [
                'id' => 'Id',
            ],
            'conditions' => [
                "Name  = '{$loc}'",
            ],
        ];

        return self::tryFetchData($query_input_data);
    }

    public static function insertABN($attributes)
    {
        $abn = $attributes['abn-number'];
        $query_input_data = [
            'object' => 'ABN__c',
            'fields_list' => [
                'id' => 'Id',
            ],
            'conditions' => [
                "Registered_ABN__c = '{$abn}'",
            ],
        ];

        $result = self::tryFetchData($query_input_data);

        if (empty($result)) {
            if (! is_numeric($abn)) {
                Log::info('Error. Failed to create ABN__c to Salesforce: '.$abn);

                return;
            }

            $query_insert_data = [
                'Name' => $attributes['business-legal-name'],
                'Registered_ABN__c' => $abn,
            ];

            $salesforce_abn_id = self::insertSalesforceObj('ABN__c', $query_insert_data);

            if ($salesforce_abn_id) {
                return $salesforce_abn_id;
            }
        } else {
            return $result[0]->Id;
        }
    }

    public static function insertAddress($address)
    {
        $address = DataHelpers::sanitizeNames($address, fields: [
            'suburb',
            'street_number',
            'street_name',
            'street_type',
            'suburb',
            'postcode',
        ]);

        $query_input_data = [
            'Street_Number__c' => $address['street_number'],
            'Street_Name__c' => $address['street_name'],
            'Street_Type__c' => $address['street_type'],
            'Suburb__c' => strtoupper($address['suburb']),
            'State__c' => $address['state'],
            'Postcode__c' => $address['postcode'],
            'Country__c' => $address['country'],
        ];

        $query_input_data = DataHelpers::removeEmptyItemsFromArray($query_input_data);

        $salesforce_address_id = self::insertSalesforceObj('Address__c', $query_input_data);

        return $salesforce_address_id;
    }

    public static function fetchAddress($address)
    {
        $address['suburb'] = strtoupper(DataHelpers::sanitizeNames($address['suburb']));
        $address['street_name'] = DataHelpers::sanitizeNames($address['street_name']);

        $query_input_data = [
            'object' => 'Address__c',
            'fields_list' => self::getAddressList(),
            'conditions' => array_filter([
                ($address['street_number'] != null) ? "Street_Number__c = '{$address['street_number']}'" : null,
                ($address['street_name'] != null) ? "Street_Name__c = '{$address['street_name']}'" : null,
                ($address['street_type'] != null) ? "Street_Type__c='{$address['street_type']}'" : null,
                ($address['suburb'] != null) ? "Suburb__c='{$address['suburb']}'" : null,
                ($address['state'] != null) ? "State__c='{$address['state']}'" : null,
                ($address['postcode'] != null) ? "Postcode__c='{$address['postcode']}'" : null,
                ($address['country'] != null) ? "Country__c='{$address['country']}'" : null,
            ]),
        ];

        return self::tryFetchData($query_input_data);
    }

    public static function getAddressList()
    {
        return [
            'sf_object_id' => 'Id',
            'street_number' => 'Street_Number__c',
            'street_name' => 'Street_Name__c',
            'suburb' => 'Suburb__c',
            'state' => 'State__c',
            'postcode' => 'Postcode__c',
            'country' => 'Country__c',
        ];
    }

    public static function getBrokerContactFieldList()
    {
        return [
            'sf_object_id' => 'Id',
            'firstname' => 'Contact_First_Name__c',
            'lastname' => 'Contact_Last_Name__c',
            'Email' => 'Contact_Email1__c',
            'Role' => 'Relationship_Type__c',
            'connective_broker_id' => 'Partner_Contact_Reference_Number1__c',
            'phone' => 'Contact_Other_Phone1__c',
            'mobile' => 'Contact_Mobile1__c',
            'sf_partner_id' => 'Partner__c',
            'parent_partner_id' => 'Partner__r.Partner_Parent__c',
        ];
    }

    /**
     * Attempts to locate the correct Relationship record in Levin.
     *
     * If the user has a username of the form "<TENANT>.<NUMBER>", then it's likely been provisioned by Levin
     * and thus can be resolved by using the number at the end of the username.
     *
     * For any other type of user (MyCRM or Nodifi Direct Partner) we use the `Partner_Contact_Reference_Number1__c` field.
     *
     * This is set by Levin when it receives a subscription payload, the payload can come from either MyCRM directly or
     * it can be a fake one created by Nodifi when the User is created via Nova.
     *
     * @return array|false|mixed
     */
    public static function fetchBrokerContactById($username)
    {
        if (config('features.provision_users_via_nodifi.enabled')) {
            $user = User::firstWhere('username', $username);

            $condition = 'Partner_Contact_Reference_Number1__c='.match (true) {
                $user->isMyCrmUser() => "'{$user->mycrm_id}'",
                default => "'{$user->id}'"
            };
        } else {
            // * strip username then get the Rel Id
            $id = substr($username, strpos($username, '.') + 1);
            $relationshipId = 'rel-'.$id;

            $condition = "Name='{$relationshipId}'";
        }

        $query_input_data = [
            'object' => 'Relationship__c',
            'fields_list' => self::getBrokerContactFieldList(),
            'conditions' => [
                $condition,
            ],
        ];

        return self::tryFetchData($query_input_data);
    }

    public static function getReferralCompanyContactFieldList()
    {
        return [
            'salesforce_id' => 'Id',
            'email' => 'Contact_Email1__c',
            'division' => 'Partner_Name__c',
            'first_name' => 'Contact_First_Name__c',
            'last_name' => 'Contact_Last_Name__c',
            'mobile' => 'Contact_Mobile1__c',
            'sf_nodifi_tenancy' => 'Nodifi_Tenancy__c',
            'sf_nodifi_role' => 'Nodifi_User_Role__c',
            'sf_partner_id' => 'Partner__c',
            'sf_account_id' => 'Associated_Account__c',
            'active' => 'Active__c',
            'mercury_id' => 'Partner_Contact_Reference_Number1__c',
            'credit_rep_or_employee' => 'Credit_Rep_or_Employee__c',
            'acr_number' => 'ACR_Number__c',
            'sf_relationship_type' => 'Relationship_Type__c',
        ];
    }

    public static function fetchReferralCompanyContactById($sf_object_id)
    {
        $query_input_data = [
            'object' => 'Relationship__c',
            'fields_list' => self::getReferralCompanyContactFieldList(),
            'conditions' => [
                "Id='{$sf_object_id}'",
            ],
        ];

        return self::tryFetchData($query_input_data);
    }

    public static function fetchPartnerByGroupId($groupId, $tenant)
    {
        $query_input_data = [
            'object' => 'Partner__c',
            'fields_list' => ['id' => 'Id', 'name' => 'Name'],
            'conditions' => [
                "NOD_Group_ID__c='{$groupId}'",
                "Current_Tenancy__c='{$tenant}'",
            ],
        ];

        return self::tryFetchData($query_input_data);
    }

    public static function getPartnerFieldList()
    {
        return [
            'id' => 'Id',
            'name' => 'Name',
            'legal_entity_name' => 'Legal_Entity_Name__c',
            'address' => 'Full_Address__c',
            'credit_auth_type' => 'Credit_Authority_Type__c',
            'credit_auth_number' => 'Credit_Authority_Number__c',
            'abn' => 'Partner_ABN1__c',
            'licensee' => 'Licensee__c',
            'licensee_name' => 'Licensee_Name__c',
            'licensee_full_address' => 'Licensee_Full_Address__c',
            'licensee_acl' => 'Licensee_ACL__c',
            'licensee_abn' => 'Licensee_ABN__c',
            'licensee_email' => 'Licensee_Email__c',
            'branding_color' => 'BrandingColour_Primary__c',
            'logo_url' => 'LogoURL__c',
        ];
    }

    public static function fetchAccountById($sf_account_name_id)
    {
        $query_input_data = [
            'object' => 'Account',
            'fields_list' => [
                'Name',
                'FirstName',
                'LastName',
            ],
            'conditions' => [
                "Id='{$sf_account_name_id}'",
            ],
        ];

        return self::tryFetchData($query_input_data);
    }

    public static function generateQueryString($query_input_data)
    {
        $object = $query_input_data['object'];
        $fields_list = $query_input_data['fields_list'];
        $conditions = $query_input_data['conditions'];
        $query_string = '';
        $n = 0;

        foreach ($fields_list as $field) {
            if ($n === 0) {
                $query_string .= $field;
            } else {
                $query_string .= ', '.$field;
            }
            $n++;
        }
        $n = 0;

        $condition_string = '';

        if (! empty($conditions)) {
            foreach ($conditions as $condition) {
                if ($n === 0) {
                    $condition_string .= $condition;
                } else {
                    $condition_string .= ' AND '.$condition;
                }
                $n++;
            }
        }

        if (! empty($condition_string)) {
            $query_string = "SELECT {$query_string} FROM {$object} WHERE {$condition_string}";
        } else {
            $query_string = "SELECT {$query_string} FROM {$object}";
        }

        return $query_string;
    }

    public static function tryFetchData($query_input_data)
    {
        $query_string = self::generateQueryString($query_input_data);

        try {
            $result = SalesforceFacade::query(sprintf($query_string));

            if (! empty(data_get($result, 'records'))) {
                return data_get($result, 'records');
            } else {
                return false;
            }
        } catch (Exception $e) {
            Log::info('Exception Error: Fetch Salesforce Data Error'.$e->getMessage());

            return false;
        }
    }

    public static function insertSalesforceObj(string $sf_object, array $lead_data, ?Application $application = null)
    {
        $data_array = DataHelpers::removeEmptyItemsFromArray($lead_data);

        try {
            $result = SalesforceFacade::create($data_array, $sf_object);

            Log::info('Success. Created Salesforce Record', [
                'sf_object' => $sf_object,
                'sf_object_id' => $result->id,
                'record' => $application->id ?? null,
            ]);

            return $result->id;
        } catch (Exception $e) {
            $error = [
                'record' => $application->id ?? null,
                'message' => $e->getMessage(),
                'objectAPI' => $sf_object,
                'statusCode' => $e->getCode(),
            ];

            self::sendEmailSFError($error, 'Create');

            Log::error('Exception Error: Create Salesforce Data Error', [
                'sf_object' => $sf_object,
                'error' => $e->getMessage(),
                'data ' => $data_array,
            ]);
        }
    }

    public static function updateSalesforceObj(string $sf_object, array $lead_data, ?Application $application = null)
    {
        $data_array = DataHelpers::removeEmptyItemsFromArray($lead_data);

        try {
            SalesforceFacade::update($data_array, $sf_object);

            Log::info('Success. Updated Salesforce Record.', [
                'sf_object' => $sf_object,
                'sf_object_id' => data_get($data_array, 'Id'),
                'record' => $application->id ?? null,
            ]);
        } catch (Exception $e) {
            $error = [
                'record' => $application->id ?? null,
                'message' => $e->getMessage(),
                'objectAPI' => $sf_object,
                'statusCode' => $e->getCode(),
            ];

            self::sendEmailSFError($error, 'Update');

            Log::error('Exception Error: Update Salesforce Data Error', [
                'sf_object' => $sf_object,
                'error' => $e->getMessage(),
                'data ' => $data_array,
            ]);

            return $e;
        }
    }

    public static function sendEmailSFError($error, $action)
    {
        $env = ucfirst(config('app.env'));

        $emailData = [
            'to' => config('mail.to.platform_errors.address'),
            'subject' => $env.' - '.getCurrentTenant().' - '.$action.' Salesforce Data Error',
            'body' => self::getErrorPushtoSF((object) $error),
            'template' => 'emails/templates/bits/error-sf-push',
        ];

        $email = new EmailController((object) $emailData);
        $email->sendMail();
    }

    public static function fetchConvertedOpportunity($lead_id)
    {
        $query_input_data = [
            'object' => 'Lead',
            'fields_list' => [
                'converted_opp_id' => 'ConvertedOpportunityId',
            ],
            'conditions' => [
                "Id = '".$lead_id."'",
                'ConvertedOpportunityId != null',
            ],
        ];

        $result = self::tryFetchData($query_input_data);

        if ($result) {
            return $result[0]->ConvertedOpportunityId;
        }
    }

    public static function fetchCase($case)
    {
        $query_input_data = [
            'object' => 'Case',
            'fields_list' => [
                'Id' => 'Id',
            ],
            'conditions' => [
                "Channel__c     = '".$case['Channel__c']."'",
                "Subject        = '".$case['Subject']."'",
                "Status         != 'Closed'",
            ],
        ];

        $result = self::tryFetchData($query_input_data);

        if ($result) {
            return $result[0]->Id;
        }
    }

    public static function fetchOpportunity(array $opportunity)
    {
        $query_input_data = [
            'object' => 'Opportunity',
            'fields_list' => [
                'Id' => 'Id',
                'StageName' => 'StageName',
            ],
            'conditions' => [
                "Nodifi_Application_GUID__c   = '".$opportunity['Nodifi_Application_GUID__c']."'",
            ],
        ];

        return self::tryFetchData($query_input_data);
    }

    public static function fetchOpportunityById(string $opportunityId): ?array
    {
        return self::tryFetchData([
            'object' => 'Opportunity',
            'fields_list' => [
                'Id' => 'Id',
                'Owner.Name' => 'Owner.Name',
                'Owner.Email' => 'Owner.Email',
            ],
            'conditions' => [
                "Id   = '".$opportunityId."'",
            ],
        ]);
    }

    public function fetchPartnerById($partner_id)
    {
        $query_input_data = [
            'object' => 'Partner__c',
            'fields_list' => self::getPartnerFieldList(),
            'conditions' => [
                "Id='{$partner_id}'",
            ],
        ];

        return self::tryFetchData($query_input_data);
    }

    public function fetchLegalEntityName($partner_id)
    {
        $query_input_data = [
            'object' => 'ABN__c',
            'fields_list' => ['id' => 'Id', 'name' => 'Name'],
            'conditions' => [
                "Id='{$partner_id}'",
            ],
        ];

        return self::tryFetchData($query_input_data);
    }

    public function queryRecords($query_input_data)
    {
        $return_data = [];
        $mapping = $query_input_data['fields_list'];
        $query_input_data['conditions']['additional'] = '';
        $query_input_data['fields_list']['extra_created_date'] = 'CreatedDate';

        $repeat = true;
        $all_info = [];
        $start_created_date = '2010-01-01T01:46:49.000Z';  // initial created_date: all records were created after 2010;
        $n = 1;

        $max_fetch = 10;  // set max_fetch to avoid excessive API calls; It's a maximum of 10*2000 = 20000 records

        while ($repeat && $n < $max_fetch) {
            // following Workaround for Offset 2000 limit on SOQL Query: https://help.salesforce.com/articleView?id=000232691&type=1
            $query_input_data['conditions']['additional'] = "CreatedDate > {$start_created_date} ORDER BY CreatedDate LIMIT 2000";
            $fetched_info = self::tryFetchData($query_input_data);

            if (! empty($fetched_info)) {
                foreach ($fetched_info as $r) {
                    $new_row = [];

                    foreach ($mapping as $key => $map) {
                        if (isset($r->$map)) {
                            $new_row[$key] = $r->$map;
                        } else {
                            $new_row[$key] = null;
                        }
                    }
                    $return_data[] = $new_row;
                }

                $last_record = $fetched_info[count($fetched_info) - 1];
                $start_created_date = $last_record->CreatedDate;

                if (count($fetched_info) < 2000) {
                    $repeat = false;
                }
            } else {
                $repeat = false;
            }
            $n++;
        }

        return $return_data;
    }

    private function getUserInfo()
    {
        $user_data = [];
        $query_input_data = [
            'object' => 'User',
            'fields_list' => [
                'sf_object_id' => 'Id',
                'firstname' => 'FirstName',
                'lastname' => 'LastName',
                'email' => 'Email',
                'division' => 'Division',
                'phone' => 'Phone',
                'mobile' => 'MobilePhone',
            ],
            'conditions' => [
                'IsActive=true',
            ],
        ];

        $user_data = $this->queryRecords($query_input_data);

        foreach ($user_data as $key => $user) {
            if (! empty($user['firstname']) && ! empty($user['lastname'])) {
                $user_data[$key]['name'] = $user['firstname'].' '.$user['lastname'];
            } else {
                $user_data[$key]['name'] = '';
            }
        }

        return $user_data;
    }
}
