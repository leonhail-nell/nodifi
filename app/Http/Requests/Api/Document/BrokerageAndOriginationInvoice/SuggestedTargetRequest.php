<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\Document\BrokerageAndOriginationInvoice;

use App\Enums\Documents\BrokerageAndOriginationInvoiceType;
use App\Enums\LenderSlug;
use App\Models\Application\Application;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class SuggestedTargetRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'applicationGuid' => [
                'required',
                'string',
                'uuid',
                Rule::exists(Application::class, 'guid'),
            ],
            'invoiceType' => [
                new Enum(BrokerageAndOriginationInvoiceType::class),
                'required',
            ],
            'lenderSlug' => [
                'required',
                new Enum(LenderSlug::class),
            ],
        ];
    }
}
