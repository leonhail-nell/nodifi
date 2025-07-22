<?php

declare(strict_types=1);

namespace App\Documents;

use App\Documents\Contracts\CanGeneratePdf;
use App\Documents\Contracts\Document;
use App\Documents\Enums\PdfGenerator;
use App\Models\Application\Application;
use Illuminate\Support\Facades\Date;

class TaxInvoiceRequest implements CanGeneratePdf, Document
{
    public function __construct(private Application $application) {}

    public function name(): string
    {
        return sprintf(
            'Tax Invoice Request for %s',
            $this->application->applicationName() ?: 'Application'
        );
    }

    public function pdfTemplate(): string
    {
        return 'pdf.tax-invoice-request';
    }

    public function data(): array
    {
        return [
            'logoPath' => resource_path('/img/logos/lmgaf.png'),
            'headerLine1' => 'Company Name Pty Ltd',
            'headerLine2' => 'ABN: 12 345 678 901',
            'headerLine3' => '123 Some Street',
            'headerLine4' => 'Adelaide, South Australia, 5000',
            'headerLine5' => '08 8000 8000',
            'date' => Date::now()->format('d/m/Y'),
            'invoiceToLine1' => 'My Company Name Pty Ltd',
            'invoiceToLine2' => '123 Some Street, Adelaide, South Australia 5000',
            'invoiceToLine3' => 'ABN: 12 345 678 901',
            'deliveryToLine1' => 'My Company Name Pty Ltd',
            'deliveryToLine2' => '123 Some Street, Adelaide, South Australia 5000',
            'deliveryToLine3' => 'ABN: 12 345 678 901',
            'brokerName' => 'John Smith',
            'brokerEmail' => 'john.smith@email.com',
            'brokerMobile' => '08 8000 8000',
        ];
    }

    public function pdfGenerator(): PdfGenerator
    {
        return PdfGenerator::Gotenberg;
    }
}
