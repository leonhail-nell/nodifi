<?php

namespace App\Helpers\Nodifi\Api;

class Wrapper {

    /**
     * Config
     *
     * @var array
     */
    public $config = [
		'api_auth_url'  => '',
		'api_url'		=> '',
        'client_id' 	=> '',
		'client_secret'	=> ''
	];

	protected $headers	= '';

	public function __construct(array $config = [])
	{
		$this->configure($config);

		$this->headers = ['Content-Type:application/json', 'Accept:application/json'];

		$this->api_auth_url = config('datapi.api_auth_url');

		$this->api_url = config('datapi.api_url');
	}

	/**
    * Overrides configuration settings
    *
    * @param array $config
    */
	protected function configure(array $config = array())
    {
        $this->config = array_replace($this->config, $config);
        return $this;
	}

	public function authGuest()
	{
		$data = [
			'client_id' => config('datapi.client_id'),
			'client_secret' => config('datapi.client_secret'),
			'grant_type' => 'client_credentials',
		];

		$access_token =$this->postOrPatch($this->api_auth_url.'/oauth/token', $data)->access_token;
		array_push($this->headers,"Authorization: Bearer $access_token");
	}

	public function createAppFromLead($slug, $lead_id)
	{
		// get leads group id
		$group = $this->getGroup('slug', 'leads');

		$data = [
			'data' => [
				'type' => 'applications',
				'relationships' => [
					'group' => [
						'data' => [
							'type' => 'groups',
							'id' => $group->data[0]->id
						],
					],
                    'leads' => [
                        'data' => [
							'type' => 'leads',
							'id' => $lead_id
						]
                    ]
				],
			],
		];

		return $this->postOrPatch($this->api_url.'/applications?template='.$slug, $data);
	}

	public function getGroup($filter = null, $value = null)
	{
		if (isset($filter) && isset($value)) {
			return $this->get($this->api_url.'/groups?filter['.$filter.']='.$value);
		}

		return $this->get($this->api_url.'/groups');
	}

	public function createPurchaseRecord($application_id, $amount)
	{
		$data = [
			'data' => [
				'type' => 'purchases',
				'attributes' => [
					'purchase-price' => $amount
				],
				'relationships' => [
					'application' => [
						'data' => [
							'type' => 'applications',
							'id' => "$application_id"
						],
					],
					'kind' => [
						'data' => [
							'type' => 'kinds',
							'id' => "9-2" // Motor Vehicle
						],
					]
				],
			],
		];

		return $this->postOrPatch($this->api_url.'/purchases', $data);
	}

	// public function updatePurchasePrice($amount, $application_id, $loan_id)
	// {
	// 	$data = [
	// 		'data' => [
	// 			'type' => 'loans',
	// 			'id' => "$loan_id",
	// 			'attributes' => [
	// 				'lead-loan-amount' => $amount,
	// 			],
	// 			'relationships' => [
	// 				'application' => [
	// 					'data' => [
	// 						'type' => 'applications',
	// 						'id' => "$application_id",
	// 					],
	// 				],
	// 			],
	// 		],
	// 	];

	// 	return $this->postOrPatch($this->api_url.'/loans/'.$loan_id, $data);
	// }

	/*
    |--------------------------------------------------------------------------
    | Helper methods
    |--------------------------------------------------------------------------
    */

	protected function get($url)
	{
		$ch = curl_init($url);

		curl_setopt( $ch, CURLOPT_HTTPHEADER, $this->headers);
		# Return response instead of printing.
		curl_setopt( $ch, CURLOPT_RETURNTRANSFER, true );
		# Send request.
		$response = curl_exec($ch);
		curl_close($ch);

		return json_decode($response);
	}

	protected function postOrPatch($url, $data)
	{
		$ch = curl_init($url);
		# Setup request to send json via POST.
		$payload = json_encode( $data );
		curl_setopt( $ch, CURLOPT_POSTFIELDS, $payload );
		curl_setopt( $ch, CURLOPT_HTTPHEADER, $this->headers);
		# Return response instead of printing.
		curl_setopt( $ch, CURLOPT_RETURNTRANSFER, true );
		# Send request.
		$response = curl_exec($ch);
		curl_close($ch);

		return json_decode($response);
	}
}