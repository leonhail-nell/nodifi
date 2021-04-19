<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Http\Request;

class NodifiServicesController extends Controller
{
    private const SERVICES_PATH = 'App\Nodifi\Services\\';

    // * Add your class services here
    private const SERVICE_CLASS_ALIAS = [
        // alias => class
        // 'convert' => 'AppConvertService', // Add when AppConvertService is Deployed
    ];

    public function run(Request $request, $serviceAlias)
    {
        if ( !isset(self::SERVICE_CLASS_ALIAS[$serviceAlias]) ) throw new Exception("Service Alias '$serviceAlias' not defined.");

        $serviceClass = self::SERVICES_PATH . self::SERVICE_CLASS_ALIAS[$serviceAlias];

        if ( !class_exists($serviceClass) ) throw new Exception("'$serviceClass' does not exist.");

        $data = $request->input();

        $service = new $serviceClass($data, false);
        $service->run();
    }
}