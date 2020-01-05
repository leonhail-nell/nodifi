<?php

namespace App\Http\Helpers\JsonApi\Response;

use App\Http\Helpers\JsonApi\Fetch;
use Doctrine\Common\Inflector\Inflector;
use Illuminate\Support\Arr;

class Included {
    // JSON:API Specific Vars

    private $resources;

    public function buildResources($relationships) {
        foreach ($relationships as $relationship => $data) {

            $this->resources[] = array_map(function($item) {
                $model = config('models.tenants.' . $item->type);

                return new Resource(Fetch::make(new $model, $item->id));
            }, $data);
        }

        $this->resources = Arr::flatten($this->resources);

        return $this;
    }

    public function response() {
        if (!$this->hasResources()) {
            return [];
        }

        $response = [];

        foreach ($this->resources as $resource) {
            $resourceOutput = $resource->output();
            $this->format($resourceOutput);

            $response[] = $resourceOutput;
        }


        return $response;
    }

    private function format(&$response) {
        $attributesWhiteList = ['name'];
        $attributes = $response['attributes'];

        foreach ($attributes as $key => $value) {
            if (! in_array($key, $attributesWhiteList)) {
                unset($response['attributes'][$key]);
            }
        }

        if (empty($response['attributes'])) {
            unset($response['attributes']);
        };
        unset($response['relationships']);
        unset($response['meta']);
    }

    private function hasResources() {
        return !empty($this->resources);
    }
}
