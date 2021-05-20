<?php

namespace App\Nodifi\Services;

use App\Http\Helpers\JsonApi\Resources;
use App\Nodifi\CalculationEngine;
use App\Nodifi\Service;

class SalesforceService extends Service
{
    protected $name = 'salesforce';

    protected function runService()
    {
        $data       = $this->data()['data'];
        $type       = $data['type'];
        $attributes = $data['attributes'];

        $appGuid = $attributes['application-guid'] ?? null;
        $body    = $attributes['body'];

        $app = $this->getApp($appGuid);

        // Add Integration Logic Here:

        dd('running SalesforceService. Add Integration Logic');
    }

    private function getApp($appGuid) {

        if ( is_null($appGuid) ) abort(404, "data.attributes.application-guid not set.");

        $app = Resources::getClass('applications')::where('guid', $appGuid);

        if ( $app->doesntExist() ) abort(404, "Application not found [guid: $appGuid].");

        if ( !$app->first()->accessible('update') ) abort(403, "You have no access to this application.");

        return $app;
    }
}