<?php

namespace App\Nodifi\ValidationEngine;

use App\Http\Helpers\JsonApi\RequestResource;
use App\Models\Application\ValidationRule;

interface ValidatorInterface
{
    public function message(): string;

    public function validate($resource, object $data): bool;

    public function validateRequest(RequestResource $resource, ValidationRule $rule): void;

    public function passed(): bool;
}
