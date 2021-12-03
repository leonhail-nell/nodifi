<?php

namespace App\Nodifi\ValidationEngine\Validators;

use App\Nodifi\ValidationEngine\ValidatorInterface;

class ReadOnlyRelationshipValidator implements ValidatorInterface {

    public function validate($resource, array $data): bool
    {
        // WIP
        
        return true;
    }

    public function message(): string
    {
        // WIP
        
        return 'The relationship ??? is read only.';
    }
}