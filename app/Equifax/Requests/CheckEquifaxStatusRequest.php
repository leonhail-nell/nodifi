<?php

declare(strict_types=1);

namespace App\Equifax\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckEquifaxStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('view', $this->user()->defaultGroup);
    }
}
