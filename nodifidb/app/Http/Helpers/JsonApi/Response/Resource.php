<?php

namespace App\Http\Helpers\JsonApi\Response;

use App\Http\Helpers\JsonApi\Functions as Helpers;

class Resource {

    /* JSON:API Specific Vars */
    // MUST have (required)
    private $id; // unless new
    private $type;
    // MAY have (optional)
    private $attributes;
    private $relationships;
    private $links;
    private $meta;

    public function __construct($model, $isOnlyIdentifier = false) {
        $this->id                   = $model->id;
        $this->type                 = $model->type;
        $this->meta                 = [];

        if (!$isOnlyIdentifier) {
            $this->attributes       = $this->buildAttributes($model);
            $this->relationships    = $this->buildRelationships($model);
            $this->links            = $this->buildLinks($model);
        }
    }

    public function output() {
        $output = [
            'id' => $this->id,
            'type' => $this->type
        ];

        if (!empty($this->attributes)) {
            $output['attributes'] = $this->attributes;
        }

        if (!empty($this->relationships)) {
            $output['relationships'] = $this->relationships;
        }

        if (!empty($this->links)) {
            $output['links'] = $this->links;
        }

        if (!empty($this->meta)) {
            $output['meta'] = $this->meta;
        }

        return $output;
    }

    private function buildAttributes($model) {

        $relationships = $model::getRelated();

        return array_filter($model->toArray(), function($attr) use ($relationships) {
            return $attr !== 'id' && !in_array($attr, $relationships);
        }, ARRAY_FILTER_USE_KEY);
    }

    private function buildRelationships($model) {

        if (empty($model::getRelated())) {
            return [];
        }

        // parse related, get relationship keys for filtering
        $relationshipsMapping = [];
        foreach ($model::getRelated() as $relationship) {
            list($_model, $relationship) = Helpers::parseRelated($relationship);

            $relationshipsMapping[$relationship] = $_model;
        }

        return $this->formatRelationships($model, $relationshipsMapping);
    }

    private function formatRelationships($modelData, $relationshipsMapping) {
        $formattedData = [];
        $relationships = $this->filterModelProperties($modelData, $relationshipsMapping);
        foreach ($relationships as $relationship => $data) {

            if ($data === null) {
                continue;
            }

            $model = Helpers::getModelInstance($relationshipsMapping[$relationship]);

            $array_formatting = function($item) use ($model) {
                return ['id' => $item['id'], 'type' => $model->type];
            };

            // NOTE: can't think of a way to check if relationship data is single or
            $idTypePair = isset($data['id']) ?
                ['id' => $data['id'], 'type' => $model->type] : array_map($array_formatting, $data);

            $formattedData[$relationship] = $idTypePair;
        }

        return $formattedData;
    }

    private function filterModelProperties($model, $propertyMapping) {
        return array_filter($model->toArray(), function($attr) use ($propertyMapping) {
            return in_array($attr, array_keys($propertyMapping));
        }, ARRAY_FILTER_USE_KEY);
    }

    private function buildLinks($model) {
        return [
            'self' => isset($model->baseRoute) ? route($model->baseRoute) . '/' . $this->id : null
        ];
    }
}
