<?php

namespace App\Http\Controllers\Api\Proxies\Nodifi;

use App\Enums\RequestHeader;
use App\Events\Services\TriggeredService;
use App\Http\Controllers\Controller;
use App\Http\Helpers\CommonHelpers;
use App\Http\Helpers\Nodifi\Api\ProxyHelpers;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Str;

abstract class NodifiApiController extends Controller
{
    const CONFIG_PATH_WINDOWS = 'App\Http\Controllers\Api\Proxies\Nodifi\Config.php';

    const CONFIG_PATH_LINUX = 'app/Http/Controllers/Api/Proxies/Nodifi/config.php';

    protected $headers = [
        'Accept' => 'application/json',
    ];

    protected $token;

    protected $post_params;

    protected $apiRouteNOD;

    protected $nodifi_api_url;

    protected $lenders;

    protected $serviceName = null;

    public function handle(?Request $request = null)
    {
        if (! empty($response = $this->nodAPICall())) {
            $this->serviceTriggered();

            return $response;
        }
    }

    public function run(Request $request)
    {
        $this->init($request);

        return $this->handle($request);
    }

    public function init(?Request $request = null)
    {
        /*
         * Note:
         * the calling of this 'init' function has been removed from the __construct method
         * (and instead put in the run methods e.g. run, runFullApp, runQuoteSetting etc)
         * in order to avoid it being called on the instantiation of the NodifiApiController class
         * which breaks the 'php artisan route:list' command
         * because this init function has a dependency on the proxied NOD (nodifi v1) API
         */

        $request ??= request();

        $this->nodifi_api_url = config('dat.nodifi_api_url');

        $this->token = $this->getAuthToken();
        $this->setConfig();

        if (is_null($request)) {
            return;
        }

        if (isset($request['attributes'])) {
            $this->setPostParams($request['attributes']);
        } else {
            $this->setPostParams($request->input());
        }
    }

    public function setPostParams($reqInputs)
    {
        $inputs = [];

        if (isset($reqInputs['data'])) {
            $inputs = ProxyHelpers::standardPayload($reqInputs['data']);
        } else {
            foreach ($reqInputs as $k => $v) {
                $inputs[$k] = $v;
            }
        }

        $inputs['token'] = $this->token;

        $this->post_params = $inputs;
    }

    public function nodAPICall()
    {
        /** @var \GuzzleHttp\Client $client */
        $client = App::make(Client::class);
        $url = $this->nodifi_api_url.'/v1/'.$this->apiRouteNOD;

        $req = $client->request('POST', $url, [
            'headers' => array_filter(array_merge($this->headers, [
                'X-Request-ID' => request()->header(RequestHeader::RequestId->value),
            ])),
            'form_params' => $this->post_params,
        ]);

        $response = json_decode($req->getBody()->getContents(), true);

        $payloadData = ProxyHelpers::standardPayload($response, false, $this->apiRouteNOD);

        if ($payloadData['data']['type'] == 'quotes') {
            $payloadData['data']['attributes']['output']['lenders'] = $this->filterRestrictedLenders($payloadData['data']['attributes']['output']['lenders']);
        }

        return $payloadData;
    }

    public function filterRestrictedLenders($lenders)
    {
        $hasRestrictedLenders = auth()->user()?->userSetting?->restrict_to_lightning_lenders;

        if (! $hasRestrictedLenders) {
            return $lenders;
        }

        return collect($lenders)
            ->filter(fn ($lender, $key) => in_array($key, $hasRestrictedLenders));
    }

    protected function getAuthToken()
    {
        $client = App::make(Client::class);
        $url = $this->nodifi_api_url.'/login';

        $config = config('dat');

        $request = $client->request('POST', $url, [
            'headers' => $this->headers,
            'form_params' => [
                'token' => $config['nodifi_jwt_token'],
                'email' => $config['nodifi_username'],
                'password' => $config['nodifi_password'],
            ],
        ]);

        $response = json_decode($request->getBody()->getContents());

        return $response->data->token;
    }

    private function setConfig()
    {
        $path = CommonHelpers::isWindows() ? self::CONFIG_PATH_WINDOWS : self::CONFIG_PATH_LINUX;
        $configData = require base_path($path);

        Config::set($configData);
    }

    private function serviceTriggered()
    {
        $service = $this->serviceName ?: Str::camel($this->apiRouteNOD);

        event(new TriggeredService("run.{$service}"));
    }
}
