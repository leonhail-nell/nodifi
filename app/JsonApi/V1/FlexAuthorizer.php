<?php

namespace App\JsonApi\V1;

/**
 * note:
 * * Fam resources almost have the same processes. They extend this class.
 */
class FlexAuthorizer extends BaseAuthorizer
{
    protected $resourceType;

    public function index($type, $request): void
    {
        $this->accessible();
    }

    public function read($record, $request): void
    {
        $this->accessible();
    }

    public function create($type, $request): void
    {
        $this->forbidden();
    }

    public function update($record, $request): void
    {
        $this->forbidden();
    }

    public function delete($record, $request): void
    {
        $this->forbidden();
    }
}
