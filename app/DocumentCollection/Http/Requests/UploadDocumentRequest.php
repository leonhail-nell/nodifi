<?php

declare(strict_types=1);

namespace App\DocumentCollection\Http\Requests;

use App\DocumentCollection\Enums\DocumentType;
use App\Models\Application\Business;
use App\Models\Application\Person;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UploadDocumentRequest extends FormRequest
{
    public function rules()
    {
        return [
            'file' => [
                'required',
                'file',
                'max:20000',
                'mimes:jpg,jpeg,png,pdf,doc,docx',
            ],
            'personId' => [
                'string',
                'required_without:businessId',
                Rule::exists(Person::class, 'id'),
            ],
            'businessId' => [
                'string',
                'required_without:personId',
                Rule::exists(Business::class, 'id'),
            ],
            'type' => [
                'required',
                Rule::enum(DocumentType::class),
            ],
            'name' => [
                'required_if:type,'.DocumentType::Custom->value,
            ],
            'isTermsAccepted' => [
                'required',
                'accepted',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'file.max' => 'File is larger than 20MB.',
        ];
    }
}
