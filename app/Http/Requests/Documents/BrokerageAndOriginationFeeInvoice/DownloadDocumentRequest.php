<?php

declare(strict_types=1);

namespace App\Http\Requests\Documents\BrokerageAndOriginationFeeInvoice;

use App\Documents\BrokerageAndOriginationFeeInvoice;
use App\Documents\DataTransferObjects\BrokerageAndOriginationFeeInvoice\InvoiceItem;
use App\Enums\Documents\BrokerageAndOriginationInvoiceTarget;
use App\Enums\Documents\BrokerageAndOriginationInvoiceType;
use App\Enums\LenderSlug;
use App\Models\Application\Application;
use App\Models\Application\Lender;
use App\Nodifi\Money\Money;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Date;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class DownloadDocumentRequest extends FormRequest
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
                'required',
                'array',
            ],
            'invoiceType.*' => [
                'required',
                new Enum(BrokerageAndOriginationInvoiceType::class),
            ],
            'lenderSlug' => [
                'required',
                new Enum(LenderSlug::class),
                Rule::exists(Lender::class, 'slug'),
            ],
            'invoiceTo' => [
                'required',
                new Enum(BrokerageAndOriginationInvoiceTarget::class),
            ],
            'invoiceDate' => [
                'required',
                'date',
            ],
            'invoiceReference' => [
                'required',
                'string',
                'max:256',
            ],
            'lineItems' => [
                'required',
                'array',
            ],
            'lineItems.*.type' => [
                'required',
                new Enum(BrokerageAndOriginationInvoiceType::class),
            ],
            'lineItems.*.description' => [
                'required',
                'string',
            ],
            'lineItems.*.priceIncGst' => [
                'required',
                'numeric',
                'min:0',
            ],
            'accountName' => [
                'required',
                'string',
                'max:256',
            ],
            'accountBsb' => [
                'required',
                'string',
                'min:0',
            ],
            'accountNumber' => [
                'required',
                'string',
                'min:0',
            ],
        ];
    }

    public function document(?Application $application = null, $preview = false): BrokerageAndOriginationFeeInvoice
    {
        return new BrokerageAndOriginationFeeInvoice(
            application: $application ?: Application::firstWhere('guid', $this->applicationGuid),
            lenderSlug: LenderSlug::from($this->lenderSlug),
            invoiceTo: BrokerageAndOriginationInvoiceTarget::from($this->invoiceTo),
            invoiceDate: Date::parse($this->invoiceDate),
            invoiceReference: $this->invoiceReference,
            invoiceItems: collect($this->lineItems)->map(fn (array $item) => new InvoiceItem(
                type: BrokerageAndOriginationInvoiceType::from($item['type']),
                description: $item['description'],
                priceIncGst: Money::make($item['priceIncGst'])
            )),
            accountName: $this->accountName,
            accountBsb: $this->accountBsb,
            accountNumber: $this->accountNumber,
            isDraft: $preview,
        );
    }
}
