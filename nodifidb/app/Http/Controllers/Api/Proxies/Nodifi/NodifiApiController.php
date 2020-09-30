<?php

namespace App\Http\Controllers\Api\Proxies\Nodifi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use GuzzleHttp\Client;
use App\Http\Helpers\Tests\CommonHelpers;
use App\Http\Helpers\Nodifi\Api\QuoteHelpers;
use App\Models\Application\Business;
use App\Models\Application\Income;
use App\Models\Application\Loan;
use App\Models\Application\Occupancy;

class NodifiApiController extends Controller
{

    protected $headers = [
        'Accept' => 'application/json',
    ];

    protected $token;
    protected $post_params;

    protected $nodifi_api_url;

    public function __construct(Request $request = null)
    {
        $this->nodifi_api_url = env('NODIFI_API_URL');
        $this->token          = $this->getAuthToken();

        $client_age = QuoteHelpers::getClientAge('1982-11-16');
        $loans = Loan::find(1);
        $income = Income::where('application_id', 1)->get();
        $business = Business::where('application_id', 1)->first();
        $occupancy = Occupancy::find(1);


        $gap_between_jobs = QuoteHelpers::getHowLongWasTheGapWeeks($income);
        $term_previous_employment = QuoteHelpers::getTimeInPreviousEmploymentMonths($income);
        $gst_registered_term = QuoteHelpers::getTimeInPreviousEmploymentMonths($income, $business);
        $term_current_employment = QuoteHelpers::getTimeInEmploymentMonths($income);
        $loan_product = QuoteHelpers::getLoanProduct($loans);


        $term_current_residential = QuoteHelpers::getTermCurrentResidential($occupancy);
        $term_previous_residential = QuoteHelpers::getTermPreviousResidential($occupancy);


        dd($term_previous_residential);


        if(isset($request['attributes'])) {
            $this->setPostParams($request['attributes']);
        } else {
            $this->setPostParams($request->input());
        }
    }

    private function setPostParams($reqInputs)
    {

        $inputs = [];

        foreach($reqInputs as $k => $v) {

            $k = str_replace('-', '_', $k);
            $inputs[$k] = $v;
        }
        $inputs['token'] = $this->token;

        $this->post_params = $inputs;
    }

    private function getAuthToken()
    {
        $client = new Client();
        $url    = $this->nodifi_api_url . '/login';

        $request = $client->request('POST', $url, [
            'headers'     => $this->headers,
            'form_params' => [
                'token'    => env('NODIFI_JWT_TOKEN'),
                'email'    => env('NODIFI_USERNAME'),
                'password' => env('NODIFI_PASSWORD')
            ]
        ]);

        $response = json_decode($request->getBody()->getContents());

        return $response->data->token;
    }

}
