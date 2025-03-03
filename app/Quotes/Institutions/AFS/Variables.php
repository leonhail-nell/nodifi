<?php

namespace App\Quotes\Institutions\AFS;

use App\Quotes\Helpers\Common as CommonHelper;
use App\Quotes\Helpers\Input as InputHelper;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class Variables
{
    public $generatedCommercialRatesTable = [];

    protected $inputs;

    protected $constants;

    private $goldClubFinalRatesCount = 11;

    public function __construct($inputs, $constants)
    {
        $this->inputs = $inputs;
        $this->constants = $constants;
    }

    // Q49
    public function getAcceptableTerm()
    {
        if ($this->inputs['loan_product'] == 'Consumer Asset') {
            if (in_array($this->inputs['asset_type'], ['Motor Vehicle', 'Leisure Goods'])) {
                if ($this->inputs['credit_history'] == 'No Infringements' && $this->inputs['previous_bankrupt'] == 'No') {
                    return 84;
                }
            }
        }

        if ($this->inputs['loan_product'] == 'Commercial Asset') {
            if ($this->inputs['credit_history'] == 'No Infringements' && $this->inputs['previous_bankrupt'] == 'No') {
                return 84;
            }
        }

        return 60;
    }

    // D39
    public function getResidentialSituation()
    {
        switch ($this->inputs['residential_status']) {
            case 'Mortgage':
            case 'Own Outright':
                $result = 'Property Owner';

                break;

            case 'Renter Agent':
            case 'Renter Private':
                $result = 'Renter';

                break;

            default:
                $result = 'Boarding, Living With Parents, Employer provided';

                break;
        }

        $result = ($this->inputs['property_owner'] == 'Yes') ? 'Property Owner' : $result;

        return (data_get($this->inputs, 'asset_type') == 'Agricultural Machinery') ? 'Consumer Tractors' : $result;
    }

    // Inputs - F15
    public function getVehicleAge()
    {
        return (int) (Carbon::now()->format('Y')) - (int) ($this->inputs['vehicle_year']);
    }

    // Q39
    public function getNAFBeforeFees()
    {
        return (float) ($this->inputs['amount_required']);
    }

    // Q26
    public function getTotalActualLenderFees()
    {
        return (float) ($this->constants['ppsr']) + (float) ($this->constants['lender_establishment']) + (float) ($this->constants['credit_search_fee']);
    }

    // Q41
    public function getNAF()
    {
        return (float) ($this->getNAFBeforeFees() + $this->getActualBrokerFee() + $this->getTotalActualLenderFees());
    }

    // Q33
    public function getActualBrokerFee()
    {
        return (float) (min($this->constants['requested_broker_fee'], $this->getMaximumBrokerFee()));
    }

    // Q31
    public function getMaximumBrokerFee()
    {
        return min(1320, $this->getNAFBeforeFees() * 0.1);
    }

    // Q48
    public function getRetailValue()
    {
        return $this->inputs['vehicle_condition'] == 'New' ? ($this->inputs['dealer_retail'] ?: 0) : ($this->inputs['retail_value'] ?: 0);
    }

    // Q55
    public function getLTVRetailOffNAF()
    {
        return (float) ($this->getRetailValue()) < 500 ? 0 : $this->getNAF() / (float) ($this->getRetailValue());
    }

    // Q55
    public function getMaxAllowedLTV()
    {
        if ($this->inputs['credit_history'] == 'No Infringements' && $this->inputs['previous_bankrupt'] == 'No') {
            return 180;
        }

        return 150;
    }

    // D43
    public function getCommercialDeal()
    {
        return $this->inputs['loan_product'] == 'Commercial Asset' ? 'Pass' : 'Fail';
    }

    // D44 = H13
    public function getApplicableRiskBucket()
    {
        return $this->getCommercialDeal() == 'Pass' ? 'Commercial' : 'Consumer';
    }

    // Q64
    public function getMaxAllowedNAF()
    {
        return 130000;
    }

    // D13
    public function getAssetAge()
    {
        return $this->getVehicleAge();
    }

    // D14
    public function getRequestedRate($ratesTable)
    {
        if (data_get($this->inputs, 'loan_product') == 'Commercial Asset') {
            return data_get($this->inputs, 'requested_writing_rate');
        }

        $rates = $this->getBaseMaxRates($ratesTable);

        return ($this->inputs['asset_broker'] == 'Yes')
            ? (($rates['max']['apr'] * 100) - $this->inputs['customer_discount_rate'])
            : ($rates['base']['apr'] * 100);
    }

    // D36
    public function getNewDemoRow()
    {
        // return floatval($this->inputs['amount_required']) >= 35000 ? 'New / Demo >= $35k' : 'New / Demo < $35k';
        return 'New/Demo';
    }

    // D37
    public function getUsedRow()
    {
        $assetAge = $this->getAssetAge();
        $residential_situation = $this->getResidentialSituation();

        if ($residential_situation == 'Property Owner') {
            if ($assetAge < 4) {
                $row = 'Used 0-3 years';
            } elseif ($assetAge < 6) {
                $row = 'Used 4-5 years';
            } elseif ($assetAge < 11) {
                $row = 'Used 6-10 years';
            } elseif ($assetAge < 21) {
                $row = 'Used 11+ years';
            } else {
                $row = 'Used 30+ years';
            }
        } elseif ($residential_situation == 'Renter') {
            if ($assetAge < 6) {
                $row = 'Used 0-5 years';
            } elseif ($assetAge < 11) {
                $row = 'Used 6-10 years';
            } elseif ($assetAge < 21) {
                $row = 'Used 11-20 years';
            } else {
                $row = 'Used 21+ years';
            }
        } elseif ($residential_situation == 'Consumer Tractors') {
            if ($assetAge <= 4) {
                $row = 'New / Demo < $35k';
            } elseif ($assetAge < 8) {
                $row = 'Used 0-3 years';
            } elseif ($assetAge < 11) {
                $row = 'Used 4-7 years';
            } else {
                $row = 'Used 8-10 years';
            }
        } else {
            if ($assetAge < 4) {
                $row = 'Used 0-3 years';
            } elseif ($assetAge < 8) {
                $row = 'Used 4-7 years';
            } elseif ($assetAge < 11) {
                $row = 'Used 8-10 years';
            } elseif ($assetAge < 21) {
                $row = 'Used 11-20 years';
            } else {
                $row = 'Used 21+ years';
            }
        }

        return $row;
    }

    // D38
    public function getActualConsumerRow()
    {
        return $this->inputs['vehicle_condition'] == 'New' || $this->inputs['vehicle_condition'] == 'Demo' ? $this->getNewDemoRow() : $this->getUsedRow();
    }

    // D40
    public function getActualConsumerRateRow()
    {
        return $this->getResidentialSituation() == 'Property Owner' ? 2 : ($this->getResidentialSituation() == 'Renter' ? 4 : 6);
    }

    // D41
    public function getMaxConsumerCommsRow()
    {
        return $this->getResidentialSituation() == 'Property Owner' ? 3 : ($this->getResidentialSituation() == 'Renter' ? 5 : 7);
    }

    // G36 - own table starts at F36
    public function getConsumerRateLoadings()
    {
        $consumerRateLoadings = 0;

        // "LVR (NAF) >120 <=140 = add 1%
        // LVR (NAF) >140 <=150 = add 2%"
        if ($this->getLTVRetailOffNAF() > 1.2) {
            if ($this->getLTVRetailOffNAF() > 1.4) {
                $consumerRateLoadings += 0.02;
            } else {
                $consumerRateLoadings += 0.01;
            }
        }

        // Credit Impaired = add 2.5%
        $consumerRateLoadings += ($this->inputs['previous_bankrupt'] === 'Yes') ? 0.025 : (($this->inputs['credit_history'] === 'No Infringements') ? 0 : 0.025);

        // 72 or 84 month term
        if ($this->getActualTerm() > 60) {
            if ($this->getResidentialSituation() == 'Property Owner') {
                $consumerRateLoadings += 0.005;
            } else {
                $consumerRateLoadings += 0.001;
            }
        }

        // Private Sale
        if ($this->inputs['vendor_type'] == 'Private Sale') {
            $consumerRateLoadings += 0.007;
        }

        // Casual under 1 year 2%, over 1 year 1%
        if ($this->inputs['employment_type'] === 'Casual') {
            if (empty($this->inputs['term_current_employment']) || $this->inputs['term_current_employment'] < 12) {
                $consumerRateLoadings += 0.02;
            } else {
                $consumerRateLoadings += 0.01;
            }
        }

        return $consumerRateLoadings;
    }

    // Actual GoldClub rates row starts at - B32
    public function getActualGoldClubRatesRow()
    {
        $rates = [];
        $residential_situation = $this->getResidentialSituation();
        $result = DB::connection('quotes')->table('afs_base_rates')
            ->where('category', 'Consumer')
            ->where('age', $this->getActualConsumerRow())
            ->where('column', $this->getColumn())
            ->where('chart_type', $residential_situation)
            ->get();

        foreach ($result as $res) {
            $rates[$res->chart_type] = [
                'rate' => ($res->rate / 100),
                'naf' => ($res->naf / 100),
            ];
        }

        return $rates;
    }

    public function getColumn()
    {
        $assetType = data_get($this->inputs, 'asset_type');
        $subAssetType = data_get($this->inputs, 'sub_asset_type');

        if ($subAssetType == 'Motorbike - Road Registered') {
            return 'Motorbikes';
        } elseif (in_array($subAssetType, ['Caravan', 'Motorhome', 'Camper Trailer'])) {
            return 'Caravans';
        } elseif (in_array($subAssetType, ['Boat - Trailered', 'Jetski'])) {
            return 'Marine';
        }

        return $assetType;
    }

    // Gold Club Final Rates table starts at - J23
    public function generateGoldClubFinalRatesTable()
    {
        $table = [];

        $starters = $this->getGoldClubRatesTableStarter();
        $rateAdjustRate = 0.002;
        $commsAdjustRate = 0.9;

        $rate = [];
        $comms = [];

        for ($i = 0; $i < $this->goldClubFinalRatesCount; $i++) {
            if ($i == 0) {
                $rate[] = (float) ($starters['rate']) + $this->getConsumerRateLoadings();
                $comms[] = (float) ($starters['comms']);
            } else {
                $rate[] = $rate[$i - 1] - $rateAdjustRate;
                $comms[] = $comms[0] * ($commsAdjustRate - (0.1 * ($i - 1)));
            }
        }

        $table['rate'] = $rate;
        $table['comms'] = $comms;

        return $table;
    }

    // Commercial Rates table starts at - I54
    public function generateCommercialRatesTable()
    {
        $rates = [];
        $age = ($this->getAssetAge() < 7 && $this->inputs['vehicle_condition'] == 'New') ? 'New to 6' : 'Used 7 Yrs Plus';

        $result = DB::connection('quotes')->table('afs_base_rates')
            ->where('category', 'Commercial')
            ->where('age', $age)
            ->select('naf', 'rate')
            ->get();

        foreach ($result as $res) {
            $rates['rate'][] = ($res->rate / 100);
            $rates['comms'][] = ($res->naf / 100);
        }

        $this->generatedCommercialRatesTable = $rates;

        return $rates;
    }

    // Consumer && Commercial Rates Table starts at - I14
    public function getConsumerCommercialRatesTable()
    {
        $consumerRatesTable = $this->generateGoldClubFinalRatesTable();
        $commercialRatesTable = $this->generateCommercialRatesTable();
        $extraRateTable = $this->extraRateTable();

        $table = [
            'consumer' => array_merge(
                $this->getActualRates($consumerRatesTable),
                $this->getBaseMaxRates($consumerRatesTable)
            ),
            'commercial' => array_merge(
                $this->getCommercialActualRate($extraRateTable),
                $this->getBaseMaxRates($extraRateTable)
            ),
        ];

        // dd($table);
        return $table;
    }

    // Final Rates table starts at - F13
    public function getFinalRates()
    {
        $ratesTable = $this->getConsumerCommercialRatesTable();

        if ($this->getApplicableRiskBucket() == 'Commercial') {
            $finalRates = $ratesTable['commercial'];
        } else {
            $finalRates = $ratesTable['consumer'];
        }

        return $finalRates;
    }

    // Q50
    public function getActualTerm()
    {
        return min((int) ($this->inputs['term_requested']), $this->getAcceptableTerm());
    }

    // Q37
    public function getResidualAmount()
    {
        return min($this->getRequestedResidual(), $this->getMaxAllowedResidual());
    }

    // for Output Variable - `Monthly Payment`
    public function getMonthlyPayment($rate)
    {
        $monthly_payment = CommonHelper::pmt(($rate * 100) / 12, $this->getActualTerm(), $this->getNAF(), $this->getResidualAmount(), $this->getPaymentTermsType()) + $this->constants['monthly_account_fee'];

        return number_format((float) $monthly_payment, 2, '.', '');
    }

    // general sub function
    public function getPaymentTermsType()
    {
        switch ($this->inputs['payment_terms']) {
            case 'In Arrears':
                return 0;

            default:
                return 1;
        }
    }

    // Q35
    public function getRequestedResidual()
    {
        return (float) ($this->inputs['balloon_requested'] ? $this->inputs['balloon_requested'] : 0);
    }

    // Q36
    public function getMaxAllowedResidual()
    {
        return $this->getNAFBeforeFees() * $this->getResidualAllowedPercentage();
    }

    // R80
    public function getResidualAllowedPercentage()
    {
        $result = 0;

        if ($this->canProductHaveBaloon() == 'Yes') {
            $term = $this->getTermColumn();
            $type = $this->getAssetRow();

            $data = DB::connection('quotes')->table('afs_allowable_residual_2')
                ->where('row', $type)
                ->where('column', $term)
                ->select('rate')
                ->get();

            if (count($data) > 0) {
                $result = (float) ($data[0]->rate);
            }
        }

        return $result;
    }

    // R76
    public function canProductHaveBaloon()
    {
        if ($this->inputs['asset_type'] == 'Motor Vehicle'
            && $this->getVehicleAge() <= 7
            && $this->inputs['credit_history'] == 'No Infringements'
            && $this->inputs['previous_bankrupt'] == 'No'
        ) {
            return 'Yes';
        }

        return 'No';
    }

    // R77
    public function getAssetRow()
    {
        $row = 'Commercial';

        if ($this->getApplicableRiskBucket() == 'Consumer') {
            if ($this->getResidentialSituation() == 'Property Owner') {
                $row = 'Property';
            } else {
                $row = 'Other';
            }
        }

        return $row;
    }

    // R78
    public function getTermColumn()
    {
        switch ($this->getActualTerm()) {
            case 12:
                $column = '12';

                break;

            case 24:
                $column = '24';

                break;

            case 36:
                $column = '36';

                break;

            case 48:
                $column = '48';

                break;

            case 60:
                $column = '60';

                break;

            default:
                $column = '>60';

                break;
        }

        return $column;
    }

    // for Output Variable - `Comission in GST`
    public function getComissionIncGST($naf, $type)
    {
        switch ($type) {
            case 'actual':
                if ($this->inputs['loan_product'] == 'Commercial Asset') {
                    $gst = 0;

                    if (InputHelper::checkInputValue($this->inputs, 'requested_writing_rate')) {
                        $gst = ($this->getNAF() * $naf) * $this->getComissionPercentage();
                    } else {
                        $gst = $this->getAsPercentageB()['brokerage'];
                    }

                    return $gst * 1.1;
                }

                return (($this->getNAF() * $naf) * $this->getComissionPercentage()) * 1.1;

            case 'base':
                return (($this->getNAF() * $naf) * $this->getComissionPercentage()) * 1.1;

            case 'max':
                return ($this->inputs['asset_broker'] == 'Yes' || $this->inputs['loan_product'] == 'Commercial Asset')
                    ? (($this->getNAF() * $naf) * $this->getComissionPercentage()) * 1.1
                    : 0;

            default:
                break;
        }
    }

    // Q51
    public function getComissionPercentage()
    {
        if ($this->getActualTerm() <= 12) {
            $perc = 0.25;
        } else {
            if ($this->getActualTerm() <= 24) {
                $perc = 0.5;
            } else {
                $perc = 1;
            }
        }

        return $perc;
    }

    public function getMaxCommission()
    {
        $commission = 0;
        $residential_situation = $this->getResidentialSituation();

        if (in_array($residential_situation, ['Property Owner', 'Renter', 'Boarding, Living With Parents, Employer provided', 'Consumer Tractors'])) {
            $commission = 5.00;
        }

        return $commission;
    }

    public function getMaxCustomerRate($rates)
    {
        if ($this->inputs['loan_product'] == 'Commercial Asset') {
            return $rates['max']['apr'] * 100;
        } else {
            return ($this->inputs['asset_broker'] == 'Yes')
                ? ($rates['max']['apr'] * 100) - $this->inputs['customer_discount_rate']
                : ($rates['base']['apr'] * 100);
        }
    }

    public function getAsPercentageA()
    {
        $variables = [];

        $ratesTable = ($this->inputs['loan_product'] == 'Consumer Asset')
            ? $this->generateGoldClubFinalRatesTable()
            : $this->generatedCommercialRatesTable;

        $maxBaseTable = $this->getBaseMaxRates($ratesTable);

        $variables['max_brokerage'] = $maxBaseTable['max']['naf'];

        $variables['requested'] = ((InputHelper::checkInputValue($this->inputs, 'brokerage_amount')) ? $this->inputs['brokerage_amount'] / $this->getNAF() : 0) * 100;

        $actual = $this->getActual($variables['requested'], $this->generatedCommercialRatesTable)['comms'];

        $variables['actual'] = $actual;

        $variables['rate_lookup'] = round($actual, 4);

        $variables['brokerage'] = ($this->getNAF() * $variables['actual']) * $this->getComissionPercentage();

        return $variables;
    }

    public function getAsPercentageB()
    {
        $variables = [];

        $percentageA = $this->getAsPercentageA();

        $ratesTable = $this->generatedCommercialRatesTable;

        $indexRate = array_search($percentageA['rate_lookup'], $ratesTable['comms']);

        $variables['lender_rate'] = $this->getLenderRate($ratesTable);

        $variables['customer_rate'] = $ratesTable['rate'][$indexRate];

        $variables['brokerage'] = $percentageA['brokerage'];

        $variables['payment'] = CommonHelper::pmt(($variables['customer_rate'] * 100) / 12, $this->getActualTerm(), $this->getNAF(), $this->getResidualAmount(), $this->getPaymentTermsType());

        return $variables;
    }

    public function getComparisonRate()
    {
        return CommonHelper::rate(60, $this->getComparisonRatePMT(), 30000, 0, 0) * 12;
    }

    public function commercialRateLoadings()
    {
        $commercialRateLoadings = 0;

        $commercialRateLoadings += ($this->inputs['previous_bankrupt'] === 'Yes' || $this->inputs['credit_history'] != 'No Infringements') ? 0.025 : 0;

        $commercialRateLoadings += ($this->inputs['vendor_type'] === 'Private Sale') ? 0.007 : 0;

        return $commercialRateLoadings;
    }

    public function getActualBaseRate($rates)
    {
        if ($this->inputs['loan_product'] == 'Consumer Asset'
            || InputHelper::checkInputValue($this->inputs, 'requested_writing_rate')
        ) {
            return $rates['base']['apr'];
        } else {
            return $this->getAsPercentageB()['lender_rate'] + $this->commercialRateLoadings();
        }
    }

    public function getActualCustomerRate($rates)
    {
        if ($this->inputs['loan_product'] == 'Consumer Asset'
            || InputHelper::checkInputValue($this->inputs, 'requested_writing_rate')
        ) {
            return $rates['actual']['apr'];
        } else {
            return $this->getAsPercentageB()['customer_rate'] + $this->commercialRateLoadings();
        }
    }

    // sub function of generateGoldClubFinalRates()
    private function getGoldClubRatesTableStarter()
    {
        $starter = [];
        $actualGoldClubRatesRow = $this->getActualGoldClubRatesRow();

        switch ($this->getResidentialSituation()) {
            case 'Consumer Tractors':
                $starter['rate'] = $actualGoldClubRatesRow['Consumer Tractors']['rate'];
                $starter['comms'] = $actualGoldClubRatesRow['Consumer Tractors']['naf'];

                break;

            case 'Property Owner':
                $starter['rate'] = $actualGoldClubRatesRow['Property Owner']['rate'];
                $starter['comms'] = $actualGoldClubRatesRow['Property Owner']['naf'];

                break;

            case 'Renter':
                $starter['rate'] = $actualGoldClubRatesRow['Renter']['rate'];
                $starter['comms'] = $actualGoldClubRatesRow['Renter']['naf'];

                break;

            case 'Boarding, Living With Parents, Employer provided':
                $starter['rate'] = $actualGoldClubRatesRow['Boarding, Living With Parents, Employer provided']['rate'];
                $starter['comms'] = $actualGoldClubRatesRow['Boarding, Living With Parents, Employer provided']['naf'];

                break;

            default:
                $starter['rate'] = $actualGoldClubRatesRow['Other Rate'];
                $starter['comms'] = $actualGoldClubRatesRow['Other Comms'];

                break;
        }

        return $starter;
    }

    private function getCommercialActualRate($extraRateTable)
    {
        $reversedTable = collect($extraRateTable)->map(function ($item) {
            return is_array($item) ? array_reverse($item) : $item;
        })->toArray();

        $rate = $this->getActual($this->inputs['requested_writing_rate'], $reversedTable);

        return [
            'actual' => [
                'apr' => $rate['rate'],
                'naf' => $rate['comms'],
            ],
        ];
    }

    // NOTE: For Commercial: Commercial rate loading doesn't need to be added to the maximum APR (see cell L16), as the table already includes this rate loading.
    private function getBaseMaxRates($ratesTable)
    {
        return [
            'max' => [
                'apr' => Arr::first($ratesTable['rate']),
                'naf' => Arr::first($ratesTable['comms']),
            ],
            'base' => [
                'apr' => Arr::last($ratesTable['rate']),
                'naf' => Arr::last($ratesTable['comms']),
            ],
        ];
    }

    private function getActualRates($ratesTable)
    {
        $rateSet = data_get($ratesTable, 'rate');
        $requestedRate = $this->getRequestedRate($ratesTable);

        $actualRate = Arr::first($rateSet, function ($rate) use ($requestedRate) {
            return (is_numeric($requestedRate) && is_numeric($rate)) ? ($requestedRate / 100) >= $rate : false;
        }) ?? Arr::last($rateSet);

        return [
            'actual' => [
                'apr' => $actualRate,
                'naf' => data_get($ratesTable, 'comms.'.array_search($actualRate, $rateSet)),
            ],
        ];
    }

    private function getLenderRate($ratesTable)
    {
        if ($this->getResidentialSituation() == 'Property Owner' && $this->inputs['gst_registered_term'] >= .5) {
            return Arr::last($ratesTable['rate']);
        }

        if ($this->getResidentialSituation() == 'Property Owner' && $this->inputs['gst_registered_term'] >= .5) {
            if ($this->getVehicleAge() < 7) {
                return $ratesTable['rate'][6];
            } else {
                return $ratesTable['rate'][10];
            }
        }

        if ($this->getResidentialSituation() != 'Property Owner' && $this->inputs['gst_registered_term'] >= .5) {
            if ($this->getVehicleAge() < 7) {
                return $ratesTable['rate'][6];
            } else {
                return $ratesTable['rate'][10];
            }
        }

        if ($this->getResidentialSituation() != 'Property Owner' && $this->inputs['gst_registered_term'] < .5) {
            return $ratesTable['rate'][6];
        }

        return 0;
    }

    private function getActual($requested, $ratesTable)
    {
        if ($this->getResidentialSituation() == 'Property Owner' && $this->inputs['gst_registered_term'] >= .5) {
            return [
                'comms' => $this->calculateRow(0, $requested, $ratesTable['comms']),
                'rate' => $this->calculateRow(0, $requested, $ratesTable['rate']),
            ];
        }

        if ($this->getResidentialSituation() == 'Property Owner' && $this->inputs['gst_registered_term'] < .5) {
            if ($this->getVehicleAge() < 7) {
                return [
                    'comms' => $this->calculateRow(4, $requested, $ratesTable['comms']),
                    'rate' => $this->calculateRow(4, $requested, $ratesTable['rate']),
                ];
            }

            if ($this->getVehicleAge() > 6) {
                return [
                    'comms' => $this->calculateRow(5, $requested, $ratesTable['comms']),
                    'rate' => $this->calculateRow(5, $requested, $ratesTable['rate']),
                ];
            }
        }

        if ($this->getResidentialSituation() != 'Property Owner' && $this->inputs['gst_registered_term'] >= .5) {
            if ($this->getVehicleAge() < 7) {
                return [
                    'comms' => $this->calculateRow(4, $requested, $ratesTable['comms']),
                    'rate' => $this->calculateRow(4, $requested, $ratesTable['rate']),
                ];
            }

            if ($this->getVehicleAge() > 6) {
                return [
                    'comms' => $this->calculateRow(5, $requested, $ratesTable['comms']),
                    'rate' => $this->calculateRow(5, $requested, $ratesTable['rate']),
                ];
            }
        }

        if ($this->getResidentialSituation() != 'Property Owner' && $this->inputs['gst_registered_term'] < 0.5) {
            return [
                'comms' => $this->calculateRow(5, $requested, $ratesTable['comms']),
                'rate' => $this->calculateRow(5, $requested, $ratesTable['rate']),
            ];
        }
    }

    private function calculateRow($key, $requested, $ratesTable)
    {
        $array = array_slice(array_reverse($ratesTable), $key);

        $roundRequested = round($requested, 2);

        return array_reduce($array, function ($prev, $curr) use ($roundRequested) {
            return $roundRequested <= ($curr * 100) ? $prev : $curr;
        }, $array[0]);
    }

    private function getComparisonRatePMT()
    {
        $pv = -30000 - $this->getTotalActualLenderFees();

        return CommonHelper::pmt($this->getFinalRates()['actual']['apr'] * 100 / 12, 60, -$pv, 0, 0) + $this->constants['monthly_account_fee'];
    }

    private function extraRateTable()
    {
        $rate = [];
        $comms = [];

        $newRatesTable = [];
        $usedRatesTable = [];

        $new = DB::connection('quotes')->table('afs_base_rates')
            ->where('category', 'Commercial')
            ->where('age', 'New to 6')
            ->select('naf', 'rate')
            ->get();

        foreach ($new as $res) {
            $newRatesTable['rate'][] = ($res->rate / 100);
            $newRatesTable['comms'][] = ($res->naf / 100);
        }

        $used = DB::connection('quotes')->table('afs_base_rates')
            ->where('category', 'Commercial')
            ->where('age', 'Used 7 Yrs Plus')
            ->select('naf', 'rate')
            ->get();

        foreach ($used as $res) {
            $usedRatesTable['rate'][] = ($res->rate / 100);
            $usedRatesTable['comms'][] = ($res->naf / 100);
        }

        for ($i = 16; $i > 0; $i--) {
            switch (true) {
                case $this->getResidentialSituation() == 'Property Owner' && $this->inputs['gst_registered_term'] >= .5:
                    if ($this->getVehicleAge() < 7) {
                        if ($i - 1 > 10) {
                            continue 2;
                        } else {
                            $rate[] = $newRatesTable['rate'][$i - 1] + $this->commercialRateLoadings();
                            $comms[] = $newRatesTable['comms'][$i - 1];
                        }
                    } else {
                        $rate[] = $usedRatesTable['rate'][$i - 1] + $this->commercialRateLoadings();
                        $comms[] = $usedRatesTable['comms'][$i - 1];
                    }

                    break;

                case $this->getResidentialSituation() == 'Property Owner' && $this->inputs['gst_registered_term'] < .5:
                    if ($i - 1 > 10) {
                        continue 2;
                    } else {
                        if ($this->getVehicleAge() < 7) {
                            if ($i - 1 > 6) {
                                continue 2;
                            } else {
                                $rate[] = $newRatesTable['rate'][$i - 1] + $this->commercialRateLoadings();
                                $comms[] = $newRatesTable['comms'][$i - 1];
                            }
                        } else {
                            $rate[] = $usedRatesTable['rate'][$i - 1] + $this->commercialRateLoadings();
                            $comms[] = $usedRatesTable['comms'][$i - 1];
                        }
                    }

                    break;

                case $this->getResidentialSituation() != 'Property Owner' && $this->inputs['gst_registered_term'] >= 0.5:
                    if ($this->getVehicleAge() < 7) {
                        if ($i - 1 > 6) {
                            continue 2;
                        } else {
                            $rate[] = $newRatesTable['rate'][$i - 1] + $this->commercialRateLoadings();
                            $comms[] = $newRatesTable['comms'][$i - 1];
                        }
                    } else {
                        if (($i - 1) == 15) {
                            $rate[] = $usedRatesTable['rate'][10] + $this->commercialRateLoadings();
                            $comms[] = $usedRatesTable['comms'][$i - 1];
                        } else {
                            $rate[] = $usedRatesTable['rate'][$i - 1] + $this->commercialRateLoadings();
                            $comms[] = $usedRatesTable['comms'][$i - 1];
                        }
                    }

                    break;

                case $this->getResidentialSituation() != 'Property Owner' && $this->inputs['gst_registered_term'] < .5:
                    if ($i - 1 > 10) {
                        continue 2;
                    } else {
                        $rate[] = $usedRatesTable['rate'][$i - 1] + $this->commercialRateLoadings();
                        $comms[] = $usedRatesTable['comms'][$i - 1];
                    }

                    break;

                default:
                    $rate[] = 0;
                    $comms[] = 0;

                    break;
            }
        }

        $extraRateTable['rate'] = array_reverse($rate);
        $extraRateTable['comms'] = array_reverse($comms);

        return array_reverse($extraRateTable);
    }
}
