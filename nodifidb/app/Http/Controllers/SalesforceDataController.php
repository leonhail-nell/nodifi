<?php

namespace App\Http\Controllers;

use App\Http\Helpers\DataHelpers;
use App\Traits\EmailData;
use Illuminate\Support\Facades\Log;

ini_set('soap.wsdl_cache_enabled', 0);

use Salesforce;

class SalesforceDataController extends Controller
{
    use EmailData;

    public static function insertSalesforceObj($sf_object, $lead_data, $application)
    {
        $query_input_data = DataHelpers::removeEmptyItemsFromArray($lead_data);

        return self::handleCreateObject("$sf_object", $query_input_data, $application);
    }

    public static function updateSalesforceObj($sf_object, $lead_data, $application)
    {
        $query_input_data = DataHelpers::removeEmptyItemsFromArray($lead_data);

        return self::handleUpdateObject("$sf_object", $query_input_data, $application);
    }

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

        $data['Lead_Loan_Amount__c'] = $data['Lead_Loan_Amount__c'] ?? 0;

        if (isset($data['Introducer__c'])) {
            $condition = [
                "FirstName      = '".$data['FirstName']."'",
                "LastName       = '".$data['LastName']."'",
                "MobilePhone    = '".$data['MobilePhone']."'",
                "Email          = '".$data['Email']."'",
                "Channel__c     = '".$data['Channel__c']."'",
                "Status        != 'Closed'",
                "Introducer__c  = '".$data['Introducer__c']."'",
                "Lead_Loan_Amount__c  = ".$data['Lead_Loan_Amount__c']."",
            ];
        } else {
            $condition = [
                "FirstName      = '".$data['FirstName']."'",
                "LastName       = '".$data['LastName']."'",
                "MobilePhone    = '".$data['MobilePhone']."'",
                "Email          = '".$data['Email']."'",
                "Channel__c     = '".$data['Channel__c']."'",
                "Status        != 'Closed'",
                "Lead_Loan_Amount__c  = ".$data['Lead_Loan_Amount__c']."",
            ];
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
                'Id'   => 'Id',
                'body' => 'Body__c',
            ],
            'conditions' => [
                "Lead__c  = '$lead_id'",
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
                "Id  = '$lead_id'",
            ],
        ];

        $result = self::tryFetchData($query_input_data);

        if ($result) {
            return $result[0]->Enquiry_Number__c;
        }
    }

    public static function fetchCaseApplicationNumber($case_id)
    {
        $query_input_data = [
            'object' => 'Case',
            'fields_list' => [
                'application_number' => 'Application_Name__r.Name',
            ],
            'conditions' => [
                "Id  = '$case_id'",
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
                "Name  = '$visa'",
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
                "Name  = '$loc'",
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
                "Registered_ABN__c = '$abn'",
            ],
        ];

        $result = self::tryFetchData($query_input_data);

        if (empty($result)) {
            if (! is_numeric($abn)) {
                Log::info('Error. Failed to create ABN__c to Salesforce: '.$abn);

                return;
            }

            $query_insert_data = [
                'Name'                   => $attributes['business-legal-name'],
                'Registered_ABN__c'      => $abn,
            ];

            $salesforce_abn_id = self::handleCreateObject('ABN__c', $query_insert_data, '', null);

            if ($salesforce_abn_id) {
                return $salesforce_abn_id;
            }
        } else {
            return $result[0]->Id;
        }
    }

    public static function insertAddress($address)
    {
        $toSanitize = [
            'suburb',
            'street_number',
            'street_name',
            'street_type',
            'suburb',
            'postcode',
        ];

        $address = DataHelpers::sanitizeNames($address, $toSanitize);

        foreach ($address as $key => $value) {
            ${$key} = $value;
        }

        $suburb = strtoupper($suburb);
        
        $query_input_data = [
            'Street_Number__c' => $street_number,
            'Street_Name__c' => $street_name,
            'Street_Type__c' => $street_type,
            'Suburb__c' => $suburb,
            'State__c' => $state,
            'Postcode__c' => $postcode,
            'Country__c' => $country,
        ];


        $query_input_data = DataHelpers::removeEmptyItemsFromArray($query_input_data);

        $salesforce_address_id = self::handleCreateObject('Address__c', $query_input_data, '', null);

        return $salesforce_address_id;
    }

    public static function fetchAddress($address)
    {
        foreach ($address as $key => $value) {
            ${$key} = $value;
        }

        $suburb = DataHelpers::sanitizeNames($suburb);
        $suburb = strtoupper($suburb);
        $street_name = DataHelpers::sanitizeNames($street_name);

        $conditions = [
            ($street_number != null) ? "Street_Number__c = '$street_number'" : null,
            ($street_name != null) ? "Street_Name__c = '$street_name'" : null,
            ($street_type != null) ? "Street_Type__c='$street_type'" : null,
            ($suburb != null) ? "Suburb__c='$suburb'" : null,
            ($state != null) ? "State__c='$state'" : null,
            ($postcode != null) ? "Postcode__c='$postcode'" : null,
            ($country != null) ? "Country__c='$country'" : null,
        ];

        $query_input_data = [
            'object' => 'Address__c',
            'fields_list' => self::getAddressList(),
            'conditions' => array_filter($conditions),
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

    public static function fetchBrokerContactById($username)
    {
        // * strip username then get the Rel Id
        $id = substr($username, strpos($username, '.') + 1);
        $relationshipId = 'rel-'.$id;

        $query_input_data = [
            'object' => 'Relationship__c',
            'fields_list' => self::getBrokerContactFieldList(),
            'conditions' => [
                //"NV2_Active__c = true",
                "Name='$relationshipId'",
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
                "Id='$sf_object_id'",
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
                "NOD_Group_ID__c='$groupId'",
                "Current_Tenancy__c='$tenant'",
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

    public function fetchPartnerById($partner_id)
    {
        $query_input_data = [
            'object' => 'Partner__c',
            'fields_list' => self::getPartnerFieldList(),
            'conditions' => [
                "Id='$partner_id'",
            ],
        ];

        return self::tryFetchData($query_input_data);
    }

    public function fetchLegalEntityName($partner_id)
    {
        $query_input_data = [
            'object' => 'ABN__c',
            'fields_list' => ['id'=>'Id', 'name' => 'Name'],
            'conditions' => [
                "Id='$partner_id'",
            ],
        ];

        return self::tryFetchData($query_input_data);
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
                "Id='$sf_account_name_id'",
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
            $query_string = "SELECT $query_string FROM $object WHERE $condition_string";
        } else {
            $query_string = "SELECT $query_string FROM $object";
        }

        return $query_string;
    }

    public function queryRecords($query_input_data)
    {
        $return_data = [];
        $mapping = $query_input_data['fields_list'];
        $query_input_data['conditions']['additional'] = '';
        $query_input_data['fields_list']['extra_created_date'] = 'CreatedDate';

        $repeat = true;
        $all_info = [];
        $start_created_date = '2010-01-01T01:46:49.000Z';  //initial created_date: all records were created after 2010;
        $n = 1;

        $max_fetch = 10;  //set max_fetch to avoid excessive API calls; It's a maximum of 10*2000 = 20000 records
        while ($repeat && $n < $max_fetch) {

            //following Workaround for Offset 2000 limit on SOQL Query: https://help.salesforce.com/articleView?id=000232691&type=1
            $query_input_data['conditions']['additional'] = "CreatedDate > $start_created_date ORDER BY CreatedDate LIMIT 2000";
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

    public static function tryFetchData($query_input_data)
    {
        $query_string = self::generateQueryString($query_input_data);

        try {
            $result = Salesforce::Query(sprintf($query_string));
            if (! empty($result->records[0])) {
                Log::info('Complete Fetch Data From Salesforce: '.$query_string);

                return $result->records;
            } else {
                Log::info('Failed to Fetch Data From Salesforce: '.$query_string);

                return false;
            }
        } catch (Exception $e) {
            Log::info('Exception Error: Fetch Salesforce Data Error (QUERY: '.$query_string.')'.$e->getMessage());

            return false;
        }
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

    private function go($data, $title)
    {

        // if (Auth::user()->hasRole("admin")) {

        $title = explode('->', $title);
        $title = implode('<span style="color:#22c0f1; font-weight:bold; letter-spacing:-0.15em; display:inline-block; padding:0 5px;">-></span>', $title);

        echo '<html><head><link rel="stylesheet" type="text/css" href="'.URL::asset(config('settings.style')).'" /></head>';

        echo '<body><div class="container">';

        echo '<div class="row">';
        echo '<div class="col-xs-12 col-md-8">';
        echo '<h3>Salesforce API Test</h3>';
        echo 'API User: <strong>'.Config('salesforce.username').'</strong>';
        echo '<br>';
        echo 'Processing Platform: <strong>'.Config('app.processing_platform').'</strong>';
        echo '</div>';

        echo '<div class="row">';
        echo '<div class="col-xs-12 col-md-8">';

        echo '<h4><strong>'.$title.'</strong></h4>';
        echo '<pre><code style="color:#aaa;">';
        echo implode('</span>[<span style="color:black;" >', explode('[', implode('</span>] =><span style="color:#0599d6;">', explode('] =>', print_r($data, true))))).'</span>';
        echo '</code></pre>';

        echo '</div><div class="col-xs-12 col-md-4">';
        echo '<h4><strong>Test Routes</strong></h4>';
        echo '<pre><code style="color:#aaa;">';
        echo '<ol style="margin-top:10px;">';
        echo "<li style='margin-top:10px;'><a href='/salesforce-api-test/'>home (no test)</a></li>";
        echo '';
        echo '</ol>';
        echo '</code></pre>';
        echo '</div>';
        echo '</div></div></div></body></html>';

        // } else {

        // 	dd("Error: authenticated user '".Auth::user()->name."' does not have permissions to access this url");
        // }
    }

    public static function handleCreateObject($object_api, $data_array, $resource = null)
    {
        try {
            $data_array = DataHelpers::removeEmptyItemsFromArray($data_array);
            $result = Salesforce::Create([$data_array], $object_api);

            if (! empty($result) && $result[0]->success) {
                Log::info("Success. Created Salesforce Record in $object_api", ['sf_object_id' => $result[0]->id, 'record' => $resource->id ?? null]);

                return $result[0]->id;
            } elseif (! $result[0]->success || $result[0]->id == null) {
                $error = [
                    'record'        =>      $resource->id ?? null,
                    'message'       =>      $result[0]->errors[0]->{'message'},
                    'objectAPI'     =>      $object_api,
                    'statusCode'    =>      $result[0]->errors[0]->{'statusCode'},
                ];

                self::sendEmailSFError($error, 'Create');

                if ($object_api == 'Lead' && class_basename($resource) == 'Applications') {
                    
                    // update application target
                    $resource->update(['stage' => 'Submission to Target Failed']);

                    // reset the assister sub active into 0
                    $resource->assisterSubmissions()->where('active',1)->update(['active' => 0]);
                   
                }

                Log::info('Exception Error: Create Salesforce Data Error (SF Object: '.$object_api.')', $error);

                return $error;
            } else {
                Log::info('Exception Error: No Response From Salesforce (SF Object: '.$object_api.')', ['Data ' => $data_array]);
            }
        } catch (\Exception $e) {
            Log::info('Exception Error: Create Salesforce Data Error (SF Object: '.$object_api.')'.$e->getMessage(), ['Data ' => $data_array]);
        }
    }

    public static function handleUpdateObject($object_api, $data_array, $resource = null)
    {
        try {

            $data_array = DataHelpers::removeEmptyItemsFromArray($data_array);
            $result = Salesforce::update([$data_array], $object_api);

            if (! empty($result) && $result[0]->success) {
                Log::info("Success. Updated Salesforce Record in $object_api", ['sf_object_id' => $result[0]->id, 'record' => $resource->id ?? null]);

                return $result[0]->id;
            } elseif (! $result[0]->success || $result[0]->id == null) {

                $error = [
                    'record'        =>      $resource->id ?? null,
                    'message'       =>      $result[0]->errors[0]->{'message'},
                    'objectAPI'     =>      $object_api,
                    'statusCode'    =>      $result[0]->errors[0]->{'statusCode'},
                ];

                self::sendEmailSFError($error, 'Update');

                if ($object_api == 'Lead' && class_basename($resource) == 'Applications') {

                    // update application target
                    $resource->update(['stage' => 'Submission to Target Failed']);

                    // reset the assister sub active into 0
                    $resource->assisterSubmissions()->where('active',1)->update(['active' => 0]);

                }

                Log::info('Exception Error: Update Salesforce Data Error (SF Object: '.$object_api.')', $error);

                return $error;
            } else {
                Log::info('Exception Error: No Response From Salesforce (SF Object: '.$object_api.')', ['Data ' => $data_array]);
            }
        } catch (\Exception $e) {

            Log::info('Exception Error: Update Salesforce Data Error (SF Object: '.$object_api.')'.$e->getMessage(), ['Data ' => $data_array]);

            return $e;
        }
    }

    public static function sendEmailSFError($error, $action)
    {
        $to = [
            config('mail.to.sales_support')[0]['address'],
            config('mail.to.salesforce_support')[0]['address'],
        ];
        $bcc = config('mail.bcc.web_support.address');
        $env = ucfirst(config('app.env'));

        if ($env == 'Production') {
            $to = ['chris.sims@positivegroup.com.au', 'tim.wells@positivegroup.com.au'];
        }

        $emailData = [
            'to' => $to,
            'bcc' => $bcc,
            'subject' => $env.' - '.$action.' Salesforce Data Error',
            'body' =>  self::getErrorPushtoSF((object) $error),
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
            ],
        ];

        $result = self::tryFetchData($query_input_data);

        if ($result) {
            return $result[0]->Id;
        }
    }
}
