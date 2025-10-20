<?php

declare(strict_types=1);

namespace App\Documents;

use App\Documents\Concerns\RendersImages;
use App\Documents\Contracts\CanGeneratePdf;
use App\Documents\Contracts\Document;
use App\Documents\Enums\PdfGenerator;
use App\Models\Application\Person;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;
use RuntimeException;

final readonly class BrokerAcknowledgement implements CanGeneratePdf, Document
{
    use RendersImages;

    private CarbonInterface $generatedAt;

    public function __construct(
        private Person $person,
    ) {
        $this->generatedAt = Date::now();
    }

    public function pdfTemplate(): string
    {
        return 'pdf.broker-acknowledgement';
    }

    public function name(): string
    {
        return $this->person->application?->id.' - Broker Acknowledgement - '.$this->person->name.' - '.Date::now()->format('YmdHis');
    }

    public function data(): array
    {
        throw_if(
            is_null($this->person->application) || is_null($this->person->application->group),
            new RuntimeException()
        );

        return [
            'title' => $this->name(),
            'logoPath' => $this->groupDocumentLogoUrl($this->person->application->group),
            'generatedAt' => $this->generatedAt->format('Y/m/d'),
            'toLender' => $this->person->application->loan?->lender_name ?: '-',
            'borrower' => $this->person->application->primaryBusiness()?->name,
            'applicantName' => $this->person->name,
            'descriptionOfGoods' => $this
                ->person
                ->application
                ->purchases
                ->pluck('formatted_description')
                ->filter(fn ($description) => filled($description))
                ->implode(', ') ?: '-',
            'brokerName' => $this->person->application->loan_writer?->name ?: '-',
            'brokerAbn' => $this->person->application->group->abn ?: '-',
        ];
    }

    public function pdfGenerator(): PdfGenerator
    {
        return PdfGenerator::Gotenberg;
    }
}
