<?php

declare(strict_types=1);

namespace App\Equifax\Requests;

use App\Nodifi\Enum\RoleName;
use Illuminate\Foundation\Http\FormRequest;

class EnableGroupEquifaxReportingRequest extends FormRequest
{
    public function authorize(): bool
    {
        if ($this->user()->hasRole(RoleName::Admin)) {
            return false;
        }

        return $this->user()->can('update', $this->user()->defaultGroup);
    }
}
