<?php

namespace App\Http\Helpers\SalesforceApi;

use App\Http\Helpers\SalesforceApi\Davispeixoto\ForceDotComToolkitForPhp\SforceEnterpriseClient as Client;
use Exception;

/**
 * Class Salesforce.
 *
 * @method  static  \SaveResult  create(array $sObjects, string $type)
 * @method  static  \QueryResult  query(string $query)
 * @method  static  \UpdateResult  update(array $sObjects, string $type, \App\Http\Helpers\SalesforceApi\Davispeixoto\ForceDotComToolkitForPhp\AssignmentRuleHeader|null $assignment_header, \App\Http\Helpers\SalesforceApi\Davispeixoto\ForceDotComToolkitForPhp\MruHeader|null $mru_header)
 */
class Salesforce
{
    /**
     * @var Client
     */
    public $sfh;

    /**
     * Salesforce constructor.
     *
     * @param  Client  $sfh
     */
    public function __construct(Client $sfh)
    {
        $this->sfh = $sfh;
    }

    /**
     * @param $method
     * @param $args
     * @return mixed
     */
    public function __call($method, $args)
    {
        return call_user_func_array([$this->sfh, $method], $args);
    }

    /**
     * Connect user into salesforce.
     *
     * @throws SalesforceException
     */
    public function connect(array $config)
    {
        $wsdl = data_get($config, 'wsdl');
        $user = data_get($config, 'username');
        $pass = data_get($config, 'password');
        $token = data_get($config, 'token');

        try {
            $this->sfh->createConnection($wsdl);
            $this->sfh->login($user, $pass.$token);
        } catch (Exception $e) {
            throw new SalesforceException(
                "Exception at Constructor: {$e->getMessage()}\n\n{$e->getTraceAsString()}"
            );
        }
    }

    /**
     * @return mixed
     */
    public function dump()
    {
        return print_r($this, true);
    }
}
