<?php

namespace App\Http\Helpers\Response\Format\JsonApi;

use App\Http\Helpers\JsonApi\Functions as Helpers;
use Doctrine\Common\Inflector\Inflector;
use Illuminate\Support\Facades\Config;

Class Data
{

    // JSON:API Specific Vars
    protected $data;
    // Custom vars
    protected $initial_data;
    protected $relationshipBag;
    protected $relationships;

    public function __construct($model = null, $rel = [])
    {
        $this->initial_data = $model;
        $this->relationshipBag = $rel;
    }

    public function response($new = false)
    {
        if ($this->isSingleResource()) {
            $response = $this->singleResource($this->initial_data);
        } else {
            $response = $this->multiResource($this->initial_data);
        }

        if ($new) {
            $this->new($response);
        }

        return $response;
    }

    public function isSingleResource() {
        return !is_countable($this->initial_data);
    }

    private function new(&$response)
    {
        if (isset($response['attributes'])) {
            unset($response['attributes']);
        }
        if (isset($response['links'])) {
            unset($response['links']);
        }
    }

    private function singleResource($data)
    {
        if ($data) {
            $this->relationshipBag = method_exists($data, 'getRelated') ? $data::getRelated() : [];
            return $this->format($data->toArray());
        }
        return null;
    }

    private function multiResource($data)
    {
        $dataSet = [];

        if (count($data) > 0) {
            foreach ($data as $d) {
                $this->relationshipBag = method_exists($d, 'getRelated') ? $d::getRelated() : [];
                $dataSet[] = $this->format($d->toArray(), $d);
            }
            return $dataSet;
        }

        return [];
    }

    private function format($data, $refData = false)
    {
        $reference_data = $refData ? $refData : $this->initial_data;

        $response['id']         = $reference_data->id;
        $response['type']       = isset($reference_data->type) ? $reference_data->type : 'uncategorized';
        $data                   = $this->filterRelationships($data);
        $response['attributes'] = $this->setAttributes($data);

        if(count($this->relationships) > 0) {
            $response['relationships'] = $this->formatRelationships($this->relationships);
        }

        //TODO: make function for this
        $links['self'] = isset($reference_data->baseRoute) ? route($reference_data->baseRoute) . '/' . $response['id'] : null;

        $response['links'] = $links;

        return $response;
    }

    private function formatRelationships()
    {
        $relationships = $this->getRelationshipsWithValues();

        return $relationships;
    }

    private function getRelationshipsWithValues()
    {
        $relationships = [];

        foreach($this->relationships as $k => $vals) {

            list($model, $relationship) = Helpers::parseRelated($k);

            $model = Config::get('models.tenants.' . Inflector::pluralize($model));
            $model = new $model;
            $items = [];

            // TODO: clean this code
            if(is_countable($vals)) {
                foreach($vals as $key => $val) {
                    $item = new \stdClass();

                    if(is_numeric($key)) {
                        $item->id = $val['id'];
                        $item->type = $model->type;
                        $items[] = $item;
                    } else {
                        $item->id = $vals['id'];
                        $item->type = $model->type;
                        $items[] = $item;
                        break;
                    }
                }
            }

            if($items) {
                $relationships[$relationship] = $items;
            }
        }

        return $relationships;
    }

    private function filterRelationships($data)
    {
        $relationships = [];

        foreach($this->relationshipBag as $rb) {

            list($model, $relationship) = Helpers::parseRelated($rb);

            if(array_key_exists($relationship, $data)) {
                $relationships[$rb] = $data[$relationship];
                unset($data[$relationship]);
            }
        }

        $this->relationships = $relationships;

        return $data;
    }

    private function setAttributes($data)
    {
        $attributes = [];

        foreach ($data as $k => $d) {
            switch ($k) {
                case 'id':
                    break;
                default:
                    $attributes[$k] = $d;
                    break;
            }
        }

        return $attributes;
    }

}
