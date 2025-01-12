<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Requests;

use App\Http\Requests\Concerns\Paginatable;
use App\Http\Requests\Contracts\HasPagination;
use Illuminate\Foundation\Http\FormRequest;

class GetScenariosRequest extends FormRequest implements HasPagination
{
    use Paginatable;
}
