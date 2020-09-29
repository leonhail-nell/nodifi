<?php

namespace App\Http\Controllers\Api\Proxies\Nodifi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use GuzzleHttp\Client;

class QuoteController extends NodifiApiController
{
    public function __construct(Request $request = null)
    {

        parent::__construct($request);
    }


    private function sanitize_keys($array)
    {
        foreach ($array['attributes'] as $k => $val) {
            $k = strtolower(preg_replace('/(?<!^)[A-Z]/', '-$0', $k));
            $k = strtolower(str_replace('_', '-', $k));
            $k = strtolower(str_replace(' ', '-', $k));

            $result['attributes'][$k] = $val;
        }

        foreach ($result['attributes'] as $keys => $values) {

            // $keys = str_replace(' ', '-', $keys); NOTE: incase dave wants to format the lender name
            // $keys = str_replace('_', '-', $keys);

            $result1['attributes']['lenders'][$keys] = $values;

            if (is_array($values)) {

                foreach ($values as $k => $v) {

                    $k = strtolower(preg_replace('/(?<!^)[A-Z]/', '-$0', $k));
                    $k = str_replace(' ', '-', strtolower($k));
                    $k = str_replace('_', '-', strtolower($k));

                    $t[] = $keys;
                    // $response['attributes']['lenders'][$keys][$k] = $v;

                    $result2['attributes']['lenders'][$keys][$k] = $v;

                    if (is_array($result2['attributes']['lenders'][$keys][$k])) {

                        foreach ($result2['attributes']['lenders'][$keys][$k] as $k2 => $vl2) {

                            // $k2 = strtolower(preg_replace('/(?<!^)[A-Z]/', '-$0', $k2));
                            $k2 = str_replace(' ', '-', strtolower($k2));
                            $k2 = str_replace('_', '-', strtolower($k2));

                            $result3['attributes']['lenders'][$keys][$k][$k2] = $vl2;

                            if (is_array($result3['attributes']['lenders'][$keys][$k][$k2])) {

                                foreach ($vl2 as $k4 => $vl3) {

                                    $k4 = str_replace(' ', '-', strtolower($k4));
                                    $k4 = str_replace('_', '-', strtolower($k4));

                                    $result4['attributes']['lenders'][$keys][$k][$k2][$k4] = $vl3;
                                }
                            } else {

                                $result4['attributes']['lenders'][$keys][$k][$k2] = $vl2;
                            }
                        }
                    } else {

                        $result3['attributes']['lenders'][$keys][$k] = $v;
                    }
                }

            } else {
                $result2['attributes']['lenders'][$keys] = $values;
            }
        }

        return $result4;
    }


    public function run(Request $request)
    {
        // die("here");

        $client = new Client();
        $url    = $this->nodifi_api_url . '/v1/quotes/run';

        $req = $client->request('POST', $url, [
            'headers'     => $this->headers,
            'form_params' => $this->post_params
        ]);

        // $response = json_decode($req->getBody()->getContents(), true);

        // $result = $this->sanitize_keys($response);

        $result = response()->json(json_decode($req->getBody()->getContents()));

        return $result;
    }
}
