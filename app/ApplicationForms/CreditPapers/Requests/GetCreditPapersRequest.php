<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Requests;

use App\Http\Requests\Concerns\Paginatable;
use App\Http\Requests\Contracts\HasPagination;
use Illuminate\Foundation\Http\FormRequest;

class GetCreditPapersRequest extends FormRequest implements HasPagination
{
    use Paginatable;
}
