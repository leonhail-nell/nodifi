<?php

namespace App\JsonApi\V1;

use App\JsonApi\V1\BaseAuthorizer;

/**
 * note:
 * * Fam resources almost have the same processes. They extend this class
 */
class FlexAuthorizer extends BaseAuthorizer
{
    protected $resourceType;

    public function index($type, $request)
    {
        $this->accessible();
    }

    public function read($record, $request)
    {
        $this->accessible();
    }

    public function create($type, $request)
    {
        $this->forbidden();
    }

    public function update($record, $request)
    {
        $this->forbidden();
    }

    public function delete($record, $request)
    {
        $this->forbidden();
    }
}
