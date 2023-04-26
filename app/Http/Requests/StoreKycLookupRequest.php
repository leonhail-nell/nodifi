<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Application\KycLookup;
use App\Nodifi\Enum\Kyc\LookupStatus;
use App\Nodifi\Enum\Kyc\Source;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class StoreKycLookupRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return $this->user()->can('create', KycLookup::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'entity' => [
                'required',
            ],
            'abn' => [
                'nullable',
                'required_without:acn',
                'abn',
            ],
            'acn' => [
                'nullable',
                'required_without:abn',
                'acn',
            ],
            'source' => [
                'required',
                new Enum(Source::class),
            ],
        ];
    }

    public function forModel(): array
    {
        return [
            'entity' => $this->validated('entity'),
            'abn' => preg_replace('/[^0-9]+/', '', $this->validated('abn') ?: '') ?: null,
            'acn' => preg_replace('/[^0-9]+/', '', $this->validated('acn') ?: '') ?: null,
            'source' => $this->enum('source', Source::class),
            'status' => LookupStatus::Pending,
        ];
    }

    public function attributes()
    {
        return [
            'abn' => 'ABN',
            'acn' => 'ACN',
        ];
    }
}
