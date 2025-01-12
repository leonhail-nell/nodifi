<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Requests;

use App\ApplicationForms\Rules\Ruleset;
use Illuminate\Foundation\Http\FormRequest;

class DebtServicingRatioRequest extends FormRequest
{
    public function rules()
    {
        return Ruleset::debtServicing('', $this->route('application'));
    }
}
