<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Requests;

use App\ApplicationForms\Rules\Ruleset;
use Illuminate\Foundation\Http\FormRequest;

class CreateOrUpdatePrimaryIndividualRequest extends FormRequest
{
    public function rules()
    {
        return Ruleset::personWithAddress('personalDetails.');
    }
}
