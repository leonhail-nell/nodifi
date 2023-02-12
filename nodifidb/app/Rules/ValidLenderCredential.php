<?php

declare(strict_types = 1);

namespace App\Rules;

use App\Models\Application\ConnectorType;
use Illuminate\Contracts\Validation\Rule;

class ValidLenderCredential implements Rule
{
    public function passes($attribute, $value)
    {
        /** @var \App\Models\Application\ConnectorType|null */
        $connectorType = ConnectorType::active()->firstWhere('slug', request()->input('connector-type'));

        if (is_null($connectorType)) {
            // Validating the connector type is not the concern of this validator.
            return true;
        }

        $tester = $connectorType
            ->makeCredentials($value)
            ->makeTester();

        // If there's no way to test the credentials, we have to assume the
        // credentials are correct.
        $result = $tester?->test() ?? true;

        return $result;
    }

    public function message()
    {
        return 'The provided lender credentials do not work.';
    }
}
