<?php

declare(strict_types=1);

namespace App\ApplicationForms\Feasibility\Requests;

use App\Http\Requests\Concerns\Paginatable;
use App\Http\Requests\Contracts\HasPagination;
use Illuminate\Foundation\Http\FormRequest;

class GetBusinessCalculatorRequest extends FormRequest implements HasPagination
{
    use Paginatable;
}
