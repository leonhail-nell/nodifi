<?php

declare(strict_types=1);

namespace App\Http\Requests\Concerns;

use App\Models\Application\ConnectorType;
use Illuminate\Contracts\Validation\Validator;

trait TestsCredentials
{
    public function withValidator(Validator $validator)
    {
        $this->testCredentialsWithValidator($validator);
    }

    protected function testCredentialsWithValidator(Validator $validator)
    {
        $validator->after(function (Validator $validator) {
            if ($this->hasCredentialsError($validator)) {
                $validator->errors()->add('settings', 'The provided lender credentials are invalid.');
            }
        });
    }

    private function hasCredentialsError(Validator $validator)
    {
        return $validator->errors()->isEmpty()
            && ! $this->credentialsConnectorType()->makeCredentials($this->credentialsSettings())->makeTester()->test();
    }

    abstract private function credentialsSettings(): array;

    abstract private function credentialsConnectorType(): ConnectorType;
}
