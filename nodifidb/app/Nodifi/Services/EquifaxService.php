<?php

namespace App\Nodifi\Services;

use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\Tests\CommonHelpers;
use App\Libraries\Array2XML;
use App\Nodifi\CalculationEngine;
use App\Nodifi\Service;
use Carbon;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class EquifaxService extends Service
{
    const GENDER_ALIAS = [
        'male' => 'M',
        'female' => 'F',
    ];

    const COUNTRY_CODE = [
        'Australia' => 'AUS',
        'New Zealand' => 'NZL',
    ];

    const OCCUPANCY_SITUATION_ALIAS = [
        'Current' => 'C',
        'Previous' => 'P',
    ];

    const STATE_CODE = [
        'new south wales' => 'NSW',
        'queensland' => 'QLD',
        'victoria' => 'VIC',
        'tasmania' => 'TAS',
        'western australia' => 'WA',
        'south australia' => 'SA',
        'new zealand' => 'NZ',
        'northern territory' => 'NT',
        'australian capital territory' => 'ACT',
    ];

    const ACCOUNT_TYPE_CODE = [
        'Unsecured' => 'PF',
        'Asset Finance' => 'AL',
    ];

    const CONFIG_PATH_WINDOWS = 'resources\files\lookup\Equifax';
    const CONFIG_PATH_LINUX = 'resources/files/lookup/Equifax';

    private $application;
    private $person;

    protected $name = 'equifax';
    protected $allowedActions = ['update'];

    protected function runService()
    {
        $response = $this->getCreditScore();

        $this->responseData = $response['data'];
        $this->responseStatus = $response['status'];
    }

    public function getCreditScore()
    {

        // * Prepare data -------------------------------------------------------------------------------------------------------------------

        $data = $this->data();

        if ($this->isQueryService()) {
            $this->person = $data;
        } else {
            abort(404, 'Equifax route service not supported.');

            /*

            Dave note:

            Route Service disabled for now, as it's not implemented to current design.

            This route service was implemented to accept a payload like this:

            {
                "data": {
                    "person-id": "{{person_id}}"
                }
            }

            We want the route service to accept a standalone payload, that has no dependency on the application/FAM records, more like the quote route service e.g. something like...

            {
                "data": {
                    "first-name": ...
                    "last-name": ...
                    "addresses": [
                        {
                            "street-number": ...
                            "street-name": ...
                            ...etc
                        },
                        {
                            "street-number": ...
                            "street-name": ...
                            ...etc
                        },
                    ],
                    ...etc
                }
            }

            Then Salesforce (and other clients) can use this service as a proxy without having to build application records first.

            We will do this later though. For now, we will just disable the route service code, and only use the query service.

            BE CAREFUL WHEN TESTING THIS WHEN WE IMPLEMENT IT LATER, TEST DATA PROVIDED BY EQUIFAX MUST BE USED TO AVOID TESTS DAMAGING REAL PEOPLES CREDIT SCORES AND CHARGING NODIFI PER REQUEST.

            */

/*
            $data = $data['data'];

            if ( !array_key_exists('person-id', $data) ) {
                abort(400, "Must contain data.person-id attribute.");
            }

            $this->person = Resources::getClass('people')::find($data['person-id']);

            if (is_null($this->person)) {
                abort(404, "Person [{$data['person-id']}] not found.");
            }
*/
        }

        //load street type lookup
        $path = CommonHelpers::isWindows() ? self::CONFIG_PATH_WINDOWS.'\streettype.json' : self::CONFIG_PATH_LINUX.'/streettype.json';
        $streetTypePath = base_path($path);
        $this->streetTypes = json_decode(file_get_contents($streetTypePath), true);

        $this->occupancies = $this->person->occupancies;

        if (is_null($this->occupancies)) {
            abort(400, 'Person must have related address record.');
        }

        $incomes = $this->person->incomes;

        if ($incomes) {
            $currentIncome = $incomes->where('income_situation', 'Current')->first();

            if ($currentIncome) {
                $this->employerName = $currentIncome->employer_name ?? null;
            }
        } else {
            abort(400, 'Person must have a current income.');
        }

        if (! isset($this->employerName)) {
            abort(400, 'Person must have Employer.');
        }

        $this->application = $this->person->application;
        $this->loans = $this->application->loan;

        CalculationEngine::calculateValuesInApplication($this->application);

        $this->calculation = $this->application->calculation;

        if (! isset($this->calculation->loan_amount)) {
            abort(400, 'Loan Amount is required.');
        }

        if (! isset($this->loans->loan_type)) {
            abort(400, 'Loan Type is required.');
        }

        if (isset($this->loans->loan_type) && $this->loans->loan_type == 'Property Finance') {
            abort(400, 'Property Finance Loan is not supported of this service.');
        }

        if (! $this->application->accessible('update')) {
            abort(403, "Forbidden Access. [Person: {$this->person->id} - Application: {$this->application->id}]");
        }

        // * API Call --------------------------------------------------------------------------------------------------------------------------

        if ($this->person->comprehensive_credit_score_source) {
            return [
                'status' => 200,
                'data' => [
                    'message' => "Equifax service did not run. Credit score for person id {$this->person->id} already exists.",
                    'person-id' => $this->person->id,
                    'score' => $this->person->comprehensive_credit_score,
                ],
            ];
        }

        $response = $this->callApi();

        $comprehensiveScore = $response['vsscore-data']['vsscore']['vsscore-masterscale'] ?? $response;

        if (is_numeric($comprehensiveScore)) {

            /*
             * * -------------------------------------------------------
             * TODO: Add CreditReport. Save result to CreditReports.
             * * -------------------------------------------------------
             */

            $this->person->comprehensive_credit_score_source = 'Equifax';
            $this->person->comprehensive_credit_score = $comprehensiveScore;
            $this->person->save();

            Log::debug(
                "Success. Class Equifax. Application: {$this->application->id} - Person: {$this->person->id}",
                ['Comprehensive Score ' => $comprehensiveScore]
            );

            return [
                'status' => 200,
                'data'   => [
                    'message' 	=> 'Credit Score Generated!',
                    'person-id'  => $this->person->id,
                    'score'   => $comprehensiveScore,
                ],
            ];
        } else {
            Log::debug(
                "Error. Class Equifax. Application: {$this->application->id} - Person: {$this->person->id}",
                ['Message' => $response]
            );

            return [
                'status' => 400,
                'data'   => [
                    'message' => 'Error. Unable to generate a Credit Score.',
                    'person-id'  => $this->person->id,
                ],
            ];
        }
    }

    private function callApi()
    {

        // * Prepare payload -------------------------------------------------------------------------------------------------------------------

        $payloadXml = $this->prepareXmlPayload();

        Log::info("Flag. Class Equifax. Application: {$this->application->id} - Person: {$this->person->id}",
            ['Payload ' => $payloadXml]
        );

        // * API Call --------------------------------------------------------------------------------------------------------------------------

        if (! $payloadXml) {
            Log::info("Error. Class Equifax. No XML Payload for Application: {$this->application->id} - Person: {$this->person->id}");

            return;
        }

        $client = new Client();
        $url = config('equifax.score-seeker.url');
        $request = [
            'headers' => [
                'Content-Type' => 'text/xml',
            ],
            'body' => $payloadXml,
        ];

        $response = $client->request('POST', $url, $request);
        $response = $response->getBody()->getContents();
        $response = $this->formatXmlResponse($response);

        Log::debug("Equifax->callApi . Application: {$this->application->id} - Person: {$this->person->id}", ['Response' => $response]);

        return $response;
    }

    private function prepareXmlPayload()
    {
        $xml = Array2XML::createXML('soapenv:Envelope', $this->xmlPayload())->saveXML();
        $payload = trim(str_replace('<?xml version="1.0"?>', '', $xml));

        return $payload;
    }

    private function xmlPayload()
    {
        $isProduction = config('equifax.mode') == 'production';

        return [

            'soapenv:Header' => [

                    '@attributes' => [
                        'xmlns:wsa' => 'http://www.w3.org/2005/08/addressing',
                    ],

                    'wsse:Security' => [
                            '@attributes' => [
                            'xmlns:wsse' => 'http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd',
                        ],
                            'wsse:UsernameToken' => [
                                'wsse:Username' => config('equifax.username'),
                                'wsse:Password' => config('equifax.password'),
                            ],

                    ],
                    'wsa:To'     => 'https://vedaxml.corp.dmz/sys2/soap11/score-seeker-v1-0',
                    'wsa:Action' => 'http://vedaxml.com/score-seeker/EnquiryRequest',
            ],

            'soapenv:Body' => [

                'scor:request' => [

                    'scor:enquiry-header' => [

                        'scor:client-reference'        => $isProduction ? $this->application->guid : 'my-ref-101',
                        'scor:operator-id'             => $isProduction ? '00590000000GR15' : 'I1N3',
                        'scor:operator-name'           => $isProduction ? 'Luke Caesar' : 'Adam Hills',
                        'scor:permission-type-code'    => 'XY',
                        'scor:product-data-level-code' => 'C',

                    ],

                    'scor:score-type' => [

                        'scor:what-if' => [
                            'scor:requested-scores' => [
                                'scor:scorecard-id' => 'EA_2.0_XY_CR_SCSK',
                            ],
                            'scor:enquiry' => [
                                'scor:account-type-code' => $isProduction ? self::ACCOUNT_TYPE_CODE[$this->loans->loan_type ?? null] : 'PF',
                                'scor:enquiry-amount' => [
                                    '@attributes' => [
                                        'currency-code' => 'AUD',
                                    ],
                                    '@value' => $this->calculation->loan_amount ?? 0,
                                ],
                                'scor:relationship-code' => 1,
                                'scor:enquiry-client-reference' => $isProduction ? $this->person->id : 'SBehRef01',
                            ],
                        ],
                    ],

                    'scor:subject-identity' => [

                        'scor:current-name' => [
                            'scor:family-name'      =>   $isProduction ? $this->person->last_name : 'Hunt',
                            'scor:first-given-name' =>   $isProduction ? $this->person->first_name : 'Matthew',
                        ],

                        'scor:addresses' => [

                            $isProduction ? $this->addressArr() : $this->testaddressArr(),

                        ],

                        'scor:drivers-licence' => [
                            'scor:number' => $isProduction ? ($this->person->drivers_licence_number ?? null) : '758811G',
                        ],

                        'scor:gender-code'   => $isProduction ? self::GENDER_ALIAS[strtolower($this->person->gender ?? null)] ?? 'U' : 'M',
                        'scor:date-of-birth' => $isProduction ? Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $this->person->date_of_birth)->format('Y-m-d') : '1970-01-26',

                        'scor:employment'         =>     [

                            'scor:employer' => [

                                '@attributes' => [
                                    'type' => 'C',
                                ],
                                'scor:name' => $isProduction ? $this->employerName : 'DATA FISH PTY LTD',

                            ],
                        ],
                    ],
                ],
            ],
        ];
    }

    private function formatXmlResponse($response)
    {
        $clean_xml = preg_replace(
            "/(<\/?)(\w+):([^>]*>)/",
            '$1$2$3',
            $response
        );

        $xml = new \SimpleXMLElement($clean_xml);
        $response = json_encode($xml->soapenvBody->vsresponse);

        return json_decode($response, true);
    }

    private function testaddressArr()
    {
        return [
            [
                [
                    '@attributes' => [
                        'type' => 'C',
                    ],
                    'scor:unit-number'   => '12',
                    'scor:street-number' => '4',
                    'scor:street-name'   => 'Hunstman',
                    'scor:street-type'   => 'CTR',
                    'scor:suburb'        => 'Pyrmont',
                    'scor:state'         => 'NSW',
                    'scor:postcode'      => '2011',
                    'scor:country-code'  => 'AUS',
                ],
            ],

            [
                [
                    '@attributes' => [
                        'type' => 'P',
                    ],
                    'scor:unit-number'   => '1',
                    'scor:street-number' => '85',
                    'scor:street-name'   => 'Walker',
                    'scor:street-type'   => 'ACCS',
                    'scor:suburb'        => 'Ultimo',
                    'scor:state'         => 'NSW',
                    'scor:postcode'      => '2031',
                    'scor:country-code'  => 'AUS',
                ],
            ],
        ];
    }

    private function addressArr()
    {
        $addreses = [];
        foreach ($this->occupancies as $key => $value) {
            $address = $value->address;

            $addreses[] = [
                '@attributes' => [
                    'type' => self::OCCUPANCY_SITUATION_ALIAS[$value->occupancy_situation ?? null],
                ],
                'scor:street-number' => $address->street_number,
                'scor:street-name'   => $address->street_name,
                'scor:street-type'   => $this->streetTypes[strtolower($address->street_type) ?? null],
                'scor:suburb'        => $address->suburb,
                'scor:state'         => self::STATE_CODE[strtolower($address->state ?? $address->state)] ?? 'OTH',
                'scor:postcode'      => $address->postcode,
                'scor:country-code'  => self::COUNTRY_CODE[$address->country ?? 'OS'],
            ];
        }

        return $addreses;
    }
}
