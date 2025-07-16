<?php

declare(strict_types=1);

namespace App\DocumentCollection\Http\Requests;

use App\DocumentCollection\Enums\DocumentType;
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
            'type' => [
                'required',
                Rule::enum(DocumentType::class),
            ],
        ];
    }
}
