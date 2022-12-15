<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\DataTransferObjects;

use Illuminate\Support\Facades\Validator;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

abstract class SubmitApplicationRequest extends FlexibleDataTransferObject
{
    public function __construct(array $parameters)
    {
        parent::__construct(tap(
            $parameters,
            fn ($parameters) => Validator::validate($parameters, static::rules())
        ));
    }

    public function toArray(): array
    {
        return $this->parseArray(array_filter($this->all(), fn ($value) => ! is_null($value)));
    }

    protected static function rules(): array
    {
        return [];
    }
}
