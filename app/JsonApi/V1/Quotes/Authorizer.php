<?php

namespace App\JsonApi\V1\Quotes;

use App\JsonApi\V1\BaseAuthorizer;
use Illuminate\Support\Facades\URL;

class Authorizer extends BaseAuthorizer
{
    protected $resourceType = 'quotes';

    // note: overwrite functions here if necessary

    // * OVERWRITTEN
    public function index($type, $request): void
    {
        $this->authUser();

        $this->restrictReadAccess();
    }

    // * OVERWRITTEN
    public function read($record, $request): void
    {
        $this->authUser();

        $this->restrictReadAccess();
    }

    private function restrictReadAccess()
    {
        // if auth user does not have access to read ALL quotes, then he does not have access to READ resource
        if (! $this->authUser->hasPermission('read', $this->resourceType, 'all')) {
            $docsPath = config('api.docs.path');
            $message = config('api.messages.restrict-quote-read');

            $message .= URL::to("{$docsPath}/resource-quotes");

            $this->forbidden($message);
        }
    }
}
