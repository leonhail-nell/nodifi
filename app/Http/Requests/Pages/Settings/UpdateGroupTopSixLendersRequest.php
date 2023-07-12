<?php

declare(strict_types=1);

namespace App\Http\Requests\Pages\Settings;

use Illuminate\Contracts\Database\Query\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateGroupTopSixLendersRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user()->hasPermission('create', 'applications', ['group', 'all']) ||
            $this->user()->groups()->where('id', $this->group)->exists();
    }

    public function rules()
    {
        return [
            'lenders' => [
                'required',
                'array',
                'size:6',
            ],
            'lenders.*.id' => [
                Rule::exists('lenders', 'id')->where(function (Builder $query) {
                    return $query->where('features', '<>', 0);
                }),
            ],
        ];
    }
}
