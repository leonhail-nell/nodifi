<?php

namespace Tests\Concerns;

trait PatchesJsonAttribute
{
    public function patchField(string $attribute, $value)
    {
        if (is_null($value)) {
            return;
        }

        return json_encode(
            array_replace_recursive($this->{$attribute} ?? [], $value ?: []) ?: null
        );
    }
}
