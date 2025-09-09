<?php

namespace App\Nodifi;

use App\Enums\RequestHeader;
use App\Events\Services\TriggeredService;
use App\Http\Helpers\CommonHelpers;
use App\Models\Application\Application;
use Exception;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Str;

abstract class Service
{
    public const ACTION_METHODS_ALIAS = [
        'create' => 'post',
        'read' => 'get (read)',
        'update' => 'patch',
        'delete' => 'delete',
        'index' => 'get (index)',
    ];

    private const SERVICES_CLASS_PATH = '\App\Nodifi\Services\\';

    private const SERVICES_FILE_PATH_LINUX = '/app/Nodifi/Services/';

    private const PARAM_PREFIX = 'run-';

    /**
     * @var \Illuminate\Http\Request
     *
     * * Gets set in NodifiServices middleware
     */
    public static $request;

    /**
     * @var string
     *
     * * Gets set in NodifiServicesController
     */
    public static $routeName;

    public $responseData = [
        'message' => 'Successful Service call.',
    ];

    public $responseStatus = 200;

    /**
     * @var mixed
     *
     * @required in __construct
     *
     * * Data needed for the service
     */
    protected $data;

    /**
     * @var string
     *
     * @required if your service is Query-based. This is what your Query Service will look for in the query params.
     */
    protected $name = null;

    /**
     * @var array
     *
     * @default QUERY Services can only be run on create & update methods, overwrite if otherwise.
     *
     * @values = create, read, update, delete, index
     */
    protected $allowedActions = ['create', 'update'];

    protected $dispatchEvent = false;

    /**
     * @var bool
     *
     * @required
     *
     * @default true. Is set to false in NodifiServicesController which controls all route services
     */
    private $isQueryService;

    /**
     * $data = default/legacy
     * $isQueryService = default/legacy
     * $name = added to set name instead of request payload and run service in other php class.
     */
    public function __construct($data, $isQueryService = true, $name = null)
    {
        if (! is_null($name)) {
            $this->name = $name;
        }

        $this->data = $data;
        $this->isQueryService = $isQueryService;
    }

    public static function list()
    {
        $delimeter = CommonHelpers::isWindows() ? '\\' : '/';
        $path = CommonHelpers::isWindows() ? self::SERVICES_CLASS_PATH : self::SERVICES_FILE_PATH_LINUX;

        $classFiles = glob(base_path().$path.'*') ?: [];

        $classes = array_map(function ($file) use ($delimeter) {
            $class = self::SERVICES_CLASS_PATH.Str::before(Str::afterLast($file, $delimeter), '.php');

            return new $class([]);
        }, $classFiles);

        return $classes;
    }

    /**
     * @param  \App\Nodifi\Service[]  $services
     */
    public static function runMany(array $services)
    {
        foreach ($services as $service) {
            $service->run();
        }
    }

    /**
     * @required in your service implementation. This is where your service logic will be located in.
     */
    abstract protected function runService();

    public function name()
    {
        if (! isset($this->name)) {
            throw new Exception('Service Name not set in your Service Class ['.class_basename($this).']');
        }

        return $this->isQueryService() ? self::PARAM_PREFIX.$this->name : $this->name;
    }

    public function isQueryService()
    {
        return $this->isQueryService;
    }

    public function isMethodForbidden()
    {
        return ! in_array(strtolower(self::$request->route()->getActionMethod()), $this->allowedActions);
    }

    public function cannotRun()
    {
        return $this->isQueryService() ? $this->cantRunQueryService() : $this->cantRunRouteService();
    }

    // * This is what the service instance uses to run your service logic.
    public function run()
    {
        if ($this->cannotRun()) {
            return false;
        }

        $this->runService();

        $this->serviceTriggered();

        return true;
    }

    // * get your service data through this function
    protected function data(?string $key = null)
    {
        return Arr::get($this->data, $key);
    }

    protected function meta()
    {
        $body = request()->input();

        if (isset($body['meta']['service']['data'])) {
            return $body['meta']['service']['data'];
        }
    }

    // * Gets the query param's value. Not found will return -> null
    protected function paramValue()
    {
        /*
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

    protected function queryParams()
    {
        return self::$request->query();
    }

    protected function serviceTriggered(): void
    {
        if (! $this->dispatchEvent) {
            return;
        }

        $application = Application::firstWhere('guid', $this->data('data.application'));

        $service = Str::camel($this->name);

        Event::dispatch(new TriggeredService("run.{$service}", $application));
    }

    protected function requestId(): string
    {
        return static::$request->header(RequestHeader::RequestId->value);
    }

    private function cantRunQueryService()
    {
        $allowedHttpMethods = [];

        // * DOES NOT run service if it is a Query Service and doesn't have the Service's Query Param i.e. $this->paramName
        $inQueryParams = array_key_exists($this->name(), $this->queryParams());

        if ($inQueryParams && $this->isMethodForbidden()) {
            foreach ($this->allowedActions as $action) {
                $allowedHttpMethods[] = self::ACTION_METHODS_ALIAS[$action];
            }

            $allowedHttpMethods = implode(', ', $allowedHttpMethods);

            abort(400, "Query service '{$this->name()}' failed. This can only run on {$allowedHttpMethods} request(s).");
        }

        return $inQueryParams == false;
    }

    private function cantRunRouteService()
    {
        return $this->name() != self::$routeName;
    }
}
