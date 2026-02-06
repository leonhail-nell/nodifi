<?php

declare(strict_types=1);

namespace App\Documents;

use App\Documents\Concerns\RendersImages;
use App\Documents\Contracts\CanGeneratePdf;
use App\Documents\Contracts\Document;
use App\Documents\DataTransferObjects\Quotes\QuoteSettingData;
use App\Documents\Enums\PdfGenerator;
use App\Models\Application\Group;
use App\Models\Application\QuoteSetting;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;

class IndicativeFinanceQuote implements CanGeneratePdf, Document
{
    use RendersImages;

    private CarbonInterface $generatedAt;

    public function __construct(
        private QuoteSetting $quoteSetting,
        private QuoteSettingData $quoteSettingData,
        private ?Group $group,
    ) {
        $this->generatedAt = Date::now();
    }

    public function name(): string
    {
        return sprintf('Indicative Finance Quote - %s', $this->quoteSetting->name ?: $this->quoteSetting->id);
    }

    public function pdfTemplate(): string
    {
        return 'pdf.indicative-finance-quote';
    }

    public function data(): array
    {
        return [
            'id' => $this->quoteSetting->id,
            'quoteId' => sprintf('#%s - %s', $this->quoteSetting->id, $this->quoteSetting->name),
            'generatedAt' => $this->generatedAt,
            'logoPath' => $this->groupDocumentLogoUrl($this->group),
            'licenseeName' => $this->group?->legal_name ?: '',
            'licenseeAbn' => $this->group?->abn ?: '',
            'quoteSettingData' => $this->quoteSettingData,
        ];
    }

    public function pdfGenerator(): PdfGenerator
    {
        return PdfGenerator::Gotenberg;
    }
}
