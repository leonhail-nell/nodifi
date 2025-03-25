<?php

declare(strict_types=1);

namespace App\Http\Requests\MyCRM;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Validator;
use Swaggest\JsonSchema\InvalidValue;
use Swaggest\JsonSchema\Schema;

class UpdateApplicationRequest extends FormRequest
{
    public function after(): array
    {
        $schema = Schema::import(json_decode(Storage::disk('schemas')->get('mycrm/application.json')));

        try {
            $schema->in(json_decode($this->getContent()));
        } catch (InvalidValue $e) {
            return [
                function (Validator $validator) use ($e) {
                    $validator->errors()->add(
                        'data',
                        $e->getMessage(),
                    );
                },
            ];
        }

        return [];
    }
}
