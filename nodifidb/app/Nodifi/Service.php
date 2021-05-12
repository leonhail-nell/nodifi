<?php

namespace App\Nodifi;

use Exception;
use Illuminate\Support\Str;

abstract class Service
{
    private const SERVICES_PATH = '\App\Nodifi\Services\\';

    /**
     * @type  \Illuminate\Http\Request
     *
     * * Gets set in NodifiServices middleware
     */
    static $request;

    /**
     * @type String
     *
     * * Gets set in NodifiServicesController
     */
    static $routeName;

    private const PARAM_PREFIX = 'run-';

    /**
     * @type Mixed
     * @required in __construct
     *
     * * Data needed for the service
     */
    private $data;

    /**
     * @type Boolean
     * @required
     * @default true. Is set to false in NodifiServicesController which controls all route services
     */
    private $isQueryService;
    /**
     * @type String
     * @required if your service is Query-based. This is what your Query Service will look for in the query params.
     */
    protected $name = null;

    /**
     * @type Array
     * @default QUERY Services can only be run on post & patch methods, overwrite if otherwise.
     */
    protected $allowedHttpMethods = ['post', 'patch'];

    public function __construct($data, $isQueryService = true) {

        $this->data = $data;
        $this->isQueryService = $isQueryService;
    }

    static function list() {

        $classFiles = glob(base_path() . self::SERVICES_PATH . '*');

        $classes = array_map(function($file) {

            $class = self::SERVICES_PATH . Str::before(Str::afterLast($file, '\\'), '.php');

            return new $class([]);

        }, $classFiles);

        return $classes;
    }

    // * get your service data through this function
    protected function data() {
        return $this->data;
    }

    public function name() {

        if ( !isset($this->name) ) throw new Exception("Service Name not set in your Service Class.");

        return $this->isQueryService() ? self::PARAM_PREFIX . $this->name : $this->name;
    }

    // * Gets the query param's value. Not found will return -> null
    protected function paramValue() {

        /**
         * * e.g.
         *
         *
         * - 1) ?your-awesome-param=theUltimateValue
         *
         * * self::$queryParams
         * * [
         * *    ...
         *
         * *    'your-awesome-param' => 'theUltimateValue'
         *
         * *    ...
         * * ]
         * *
         *
         * - 2) ?another-awesome-param[but-with-perks]=theMegaUltimateValue
         *
         * * self::$queryParams
         * * [
         * *    ...
         *
         * *    'another-awesome-param' => [
         * *        'but-with-perks' => 'theMegaUltimateValue'
         * *    ]
         *
         * *    ...
         * * ]
         */

        return $this->queryParams()[$this->name()] ?? null;
    }

    protected function queryParams() {
        return self::$request->query();
    }

    public function isQueryService() {
        return $this->isQueryService;
    }

    public function isMethodForbidden() {
        return !in_array(strtolower(self::$request->method()), $this->allowedHttpMethods);
    }

    private function cantRunQueryService() {

        // * DOES NOT run service if it is a Query Service and doesn't have the Service's Query Param i.e. $this->paramName
        $inQueryParams = array_key_exists($this->name(), $this->queryParams());

        if ($inQueryParams && $this->isMethodForbidden()) {

            $allowedHttpMethods = strtoupper(implode(',', $this->allowedHttpMethods));

            abort(400, "Query service '{$this->name()}' failed. This can only run on $allowedHttpMethods request(s).");
        }

        return $inQueryParams == false;
    }

    private function cantRunRouteService() {
        return $this->name() != self::$routeName;
    }

    public function cannotRun() {
        return $this->isQueryService() ? $this->cantRunQueryService() : $this->cantRunRouteService();
    }

    // * This is what the service instance uses to run your service logic.
    public function run() {

        if ( $this->cannotRun() ) return false;

        $this->runService();

        return true;
    }

    /**
     * @param Array<Service>
     */
    static function runMany(Array $services) {

        foreach($services as $service) {
            $service->run();
        }
    }

    /**
     * @required in your service implementation. This is where your service logic will be located in.
     */
	abstract protected function runService();
}