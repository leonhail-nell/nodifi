<?php

namespace App\Nodifi\ValidationEngine;

interface ValidatorInterface
{
    public function message(): string;

    public function validate($resource, array $data): bool;
}
