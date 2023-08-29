<?php

namespace App\JsonApi\V1;

class FlexAuthorizer extends BaseAuthorizer
{
    protected $resourceType;

    public function index($type, $request): void
    {
        $this->authUser();

        $this->authUser ? $this->accessible() : false;
    }

    public function read($record, $request): void
    {
        $this->authUser();

        $this->authUser ? $this->accessible() : false;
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
