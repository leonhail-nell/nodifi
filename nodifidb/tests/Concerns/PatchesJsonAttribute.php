<?php

namespace Tests\Concerns;

trait PatchesJsonAttribute
{
    public function patchField($attribute, $value)
    {
        return json_encode(
            array_replace_recursive($this->{$attribute} ?? [], $value ?: []) ?: null
        );
    }
}
