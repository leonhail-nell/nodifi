<?php

namespace App\Http\Requests\Concerns;

trait AuthorizesAfterValidation
{
    abstract public function authorizeValidated();

    public function authorize(): bool
    {
        return true;
    }

    public function withValidator($validator)
    {
        $this->authorizeWithValidator($validator);
    }

    protected function authorizeWithValidator($validator)
    {
        $validator->after(function ($validator) {
            if (! $validator->failed() && ! $this->authorizeValidated()) {
                $this->failedAuthorization();
            }
        });
    }
}
