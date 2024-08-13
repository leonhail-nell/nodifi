<?php

namespace App\Http\Helpers\JsonApi;

use CloudCreativity\LaravelJsonApi\Http\Requests\CreateResource;
use CloudCreativity\LaravelJsonApi\Http\Requests\DeleteResource;
use CloudCreativity\LaravelJsonApi\Http\Requests\FetchRelated;
use CloudCreativity\LaravelJsonApi\Http\Requests\FetchResource;
use CloudCreativity\LaravelJsonApi\Http\Requests\FetchResources;
use CloudCreativity\LaravelJsonApi\Http\Requests\UpdateResource;

class RequestResource
{
    private $request;

    private $data = [];

    public function __construct($request)
    {
        $this->request = $request;
        $body = $request->all();
        $this->data = $body['data'] ?? null;
    }

    public static function formatRelationshipAlias($alias)
    {
        return str_replace('-', '', lcfirst(ucwords($alias, '-')));
    }

    public function id()
    {
        return $this->request->getResourceId();
    }

    public function type(): string
    {
        return $this->request->getResourceType();
    }

    public function attributes(): array
    {
        return $this->data['attributes'] ?? [];
    }

    public function relationships($name = null)
    {
        $relationships = $this->data['relationships'] ?? [];

        $output = [];

        foreach ($relationships as $relationship => $data) {
            $data = $data['data'];

            if (empty($data)) {
                continue;
            }

            if (is_array(current(array_values($data)))) {
                foreach ($data as $item) {
                    $type = $item['type'];
                    $id = $item['id'];

                    $output[$relationship][] = [$type, $id];
                }
            } else {
                $type = $data['type'];
                $id = $data['id'];

                $output[$relationship][] = [$type, $id];
            }
        }

        return ($output && $name) ? ($output[$name] ?? []) : $output;
    }

    public function record()
    {
        $id = $this->id();
        $type = $this->type();
        $resource = Resources::getClass($type);

        return $id ? $resource::find($id) : null;
    }

    public function requestMethod()
    {
        if ($this->request instanceof CreateResource) {
            $method = 'create';
        } elseif ($this->request instanceof FetchResource ||
                    $this->request instanceof FetchResources ||
                    $this->request instanceof FetchRelated) {
            $method = 'read';
        } elseif ($this->request instanceof UpdateResource) {
            $method = 'update';
        } elseif ($this->request instanceof DeleteResource) {
            $method = 'delete';
        }

        return $method ?? null;
    }

    public function requestMethodIsCreate()
    {
        return $this->requestMethod() == 'create';
    }

    public function requestMethodIsRead()
    {
        return $this->requestMethod() == 'read';
    }

    public function requestMethodIsUpdate()
    {
        return $this->requestMethod() == 'update';
    }

    public function requestMethodIsDelete()
    {
        return $this->requestMethod() == 'delete';
    }
}
