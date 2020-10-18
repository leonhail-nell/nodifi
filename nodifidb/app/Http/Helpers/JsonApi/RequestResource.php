<?php

namespace App\Http\Helpers\JsonApi;

use CloudCreativity\LaravelJsonApi\Http\Requests\ValidatedRequest;

class RequestResource
{
    private $data = [];

    public function __construct(ValidatedRequest $request)
    {
        $body = $request->all();
        $this->data = $body['data'];
    }

    public function type(): string
    {
        return $this->data['type'] ?? '';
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
}
