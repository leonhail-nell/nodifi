<?php

namespace App\Nodifi\Mapping\Salesforce\Lists;

use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;
use App\Models\Application\Application;
use App\Models\Application\Lender;
use App\Nodifi\Mapping\Salesforce\ApplicationData;

class OpportunityList
{
    private function getProp($asset_list, $residential_situation)
    {
        $has_owner_occupied = false;
        $has_investment_prop = false;

        if ($asset_list) {
            foreach ($asset_list as $key => $value) {
                if ($value['Asset_Type__c'] == 'Investment Property') {
                    $has_investment_prop = true;
                }
            }
        }

        if ($residential_situation != null) {
            if ($residential_situation == 'Mortgage - Owner Occupied' || $residential_situation == 'Own Outright') {
                $has_owner_occupied = true;
            }
        }

        return [$has_owner_occupied, $has_investment_prop];
    }

    public function getList($asset_list)
    {
        $resources = ApplicationData::$resources;
        $loans = $resources['loans'];
        $occupancies = ($resources['occupancies']) ?? null;
        $addresses = ($resources['addresses']) ?? null;
        $application = ApplicationData::$application;
        $app = Application::find($application['id']);
        $this->sub = $this->app->assistersubmissions->firstWhere('active', 1);

        if (isset($resources['people'])) {
            $person = Helpers::getLeadPrimaryPerson($resources['calculations'], $resources['people']);
            $primary_person = $person['id'];
        } else {
            $primary_person = null;
        }

        [$current_address, $current_occupancy] = Helpers::getCurrentOccupancy($occupancies, $addresses, $primary_person);

        $residential_situation = ($current_occupancy != null) ? $current_occupancy['residential-situation'] : null;

        $attributes = $loans['attributes'];

        [$has_owner_occupied, $has_investment_prop] = $this->getProp($asset_list, $residential_situation);

        $lender = $attributes['selected-lender-quote-algorithm-slug'] ? Lender::fromQuoteAlgorithmSlug($attributes['selected-lender-quote-algorithm-slug']) : null;
        
        return [
            'opportunity' => [
                'attributes' => [
                    'type' => 'Opportunity',
                ],
                'Has_Investment_Prop__c'            =>      $has_investment_prop,
                'Has_Owner_Occupied__c'             =>      $has_owner_occupied,
                'Required_Loan_Amount__c'           =>      $attributes['requested-required-loan-amount'],
                'Hub_Lender_Selected__c'            =>      $lender ? $lender->name : null,
                'Client_Ideal_Repayment__c'         =>      $attributes['budgeted-payment-amount'],
                'Requested_Payment_Frequency__c'    =>      $attributes['requested-payment-frequency'],
                'Hub_Term_months__c'                =>      $attributes['quoted-term-months'],
                'Hub_Monthly_Payments__c'           =>      $attributes['quoted-monthly-payments'],
                'Hub_Payment_Terms__c'              =>      $attributes['quoted-payment-terms'],
                'Hub_NAF__c'                        =>      $attributes['quoted-naf'],
                'Hub_Balloon__c'                    =>      $attributes['quoted-balloon'],
                'Hub_Base_Rate__c'                  =>      $attributes['quoted-base-rate'],
                'Hub_Customer_Rate__c'              =>      $attributes['quoted-customer-rate'],
                'Hub_Broker_Commission_inc_GST__c'  =>      number_format((float) $attributes['quoted-broker-commission-inc-gst'], 2, '.', ''),
                'Hub_Bank_Fees__c'                  =>      $attributes['quoted-bank-fees'],
                'Hub_Broker_Fee__c'                 =>      $attributes['quoted-broker-fee'],
                'Hub_Account_Fee__c'                =>      $attributes['quoted-account-fee'],
                'Broker_Comments__c'                =>      $attributes['submission-comments'],
                'Sale_Type__c'                      =>      $attributes['sale-type'],
                'SUM_Purchase_Price__c'             =>      $attributes['sum-purchase-price'],
                'Bank_BSB_Number__c'                =>      $attributes['bank-bsb-number'],
                'Bank_Account_Name__c'              =>      $attributes['bank-account-name'],
                'Bank_Account_Number__c'            =>      $attributes['bank-account-number'],
                'Personal_Loan_Reason__c'           =>      $attributes['personal-loan-reason'],
                'Scenario__c'                       =>      data_get($this->sub->external_data, 'sf-scenario'),

            ],
        ];
    }
}
