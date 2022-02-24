<?php

namespace App\Nodifi\Lenders\Plenti;

use App\Http\Controllers\EmailController;
use App\Http\Helpers\LenderHelpers;
use App\Http\Helpers\Tests\CommonHelpers;
use App\Models\Application\LenderSub;
use App\Nodifi\Lenders\Traits\Plenti as PlentiTraits;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Str;

abstract class BaseApi
{
    protected $name = 'plenti'; //* get this from the service request
    public $application;

    public function __construct($application)
    {
        
        $this->application = $application;

        //* Load all the enums
        $this->enums = LenderHelpers::getEnumValues(ucfirst(Str::camel($this->name)));

        //* Plenti URL
        $this->url = config('services.'.$this->name.'.url');
    }

    protected function data()
    {
        return $this->application;
    }

    abstract protected function runLender();
    abstract protected function setRequest();
    abstract protected function setPayload();

    public function run()
    {
        return $this->runLender();
    }

    protected function post($request, $endpoint)
    {
        $client = new Client();
        $url = $this->url.'/'.$endpoint;

        // * email sent to chris
        if (config('app.env') == 'dev' && strpos($endpoint, 'lenderApplication') !== false) {
            $nodifiURL = LenderHelpers::getApplicationURL($this->application);

            $emailData = [
                'to' => 'chris.sims@nodifi.com.au',
                'cc' => ['joy.tapar@nodifi.com.au', 'vianca.aquino@nodifi.com.au'],
                'subject' => ucfirst(config('app.env')).' - Plenti JSON Request',
                'body' =>  ['url'=> $nodifiURL, 'body' =>  $request['body']],
                'template' => 'emails/templates/bits/any',
            ];

            $email = new EmailController((object) $emailData);
            $email->sendMail();
        } 

        try {
            $response = $client->request('POST', $url, $request);
            $response = $response->getBody()->getContents();
        } catch (\Exception $exception) {
            
            if (config('app.env') == 'production' && strpos($endpoint, 'lenderApplication') !== false) {
                $data = [
                    'application' => $this->application,
                    'api-endpoint' => $endpoint,
                    'error-message' => $exception->getMessage(),
                    'request-payload' => $request['body'],
                ];
    
                $lenderName = ucwords(str_replace('-', ' ', $this->name));
    
                LenderHelpers::sendErrorEmailNotif($data, $lenderName);
            } 
            
            Log::error('Application ID: '.$this->application->id.' | Plenti unable to run POST method: '.$exception->getMessage().' | Payload : '.$request['body']);
            

            return [
                'code' => 500,
                'message' => 'Plenti unable to run. '.$exception->getMessage(),
            ];
        }

        return $response;
    }

    protected function get($request, $endpoint)
    {
        $client = new Client();
        $url = $this->url.'/'.$endpoint;

        try {
            $response = $client->request('GET', $url, $request);
            $response = $response->getBody()->getContents();
        } catch (\Exception $exception) {
            Log::error('Application ID: '.$this->application->id.' | Plenti unable to run GET method: '.$exception->getMessage());

            return [
                'code' => 400,
                'message' => 'Plenti unable to run. '.$exception->getMessage(),
            ];
        }

        return $response;
    }

    protected function put($request, $endpoint)
    {
        $client = new Client();

        $url = $this->url.'/'.$endpoint;

        try {
            $response = $client->request('PUT', $url, $request);
            $response = $response->getBody()->getContents();
        } catch (\Exception $exception) {
            Log::error('Application ID: '.$this->application->id.' | Plenti unable to run: '.$exception->getMessage().' | Payload : '.$request['body']);

            return [
                'code' => 400,
                'message' => 'Plenti unable to run. '.$exception->getMessage(),
            ];
        }

        return $response;
    }

    protected function validate($payload, $path)
    {
        $fields = include base_path($path);
        $rules = [];

        $validatablePayload = [];
        array_walk_recursive($payload, function ($val, $key) use (&$validatablePayload) {
            $validatablePayload[$key] = $val;
        });

        foreach ($fields as $fieldName => $field) {
            $rules[$fieldName] = $field['rules'];
        }

        return Validator::make($validatablePayload, $rules);
    }

    protected function saveReferenceId($responseId, $name)
    {
        if (!empty($responseId)) {
            $lenderSub = new LenderSub();
            $lenderSub->application()->associate($this->application);
            $lenderSub->application;
            $lenderSub->external_reference = $responseId ?? null;
            $lenderSub->name = $name;
            $lenderSub->save();
        }else{
            Log::error('Error. Unable to save external reference Id. Lender Name : ', $name . ' Application Id : '. $this->application->id);
        }
        
    }
}
