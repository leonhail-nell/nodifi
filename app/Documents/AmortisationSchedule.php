<?php

declare(strict_types=1);

namespace App\Documents;

use App\Calculators\StructuredPayments\AmortisationCalculator;
use App\Calculators\StructuredPayments\Data\AmortisationFormData;
use App\Documents\Concerns\RendersImages;
use App\Documents\Contracts\CanGeneratePdf;
use App\Documents\Contracts\Document;
use App\Documents\Enums\PdfGenerator;
use App\Models\Application\Application;
use App\Models\Application\Calculator;
use BaconQrCode\Exception\RuntimeException;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;

class AmortisationSchedule implements CanGeneratePdf, Document
{
    use RendersImages;

    private CarbonInterface $generatedAt;

    public function __construct(
        private Application $application,
        private ?Calculator $calculator,
    ) {
        throw_if(
            filled($calculator) && $application->id !== $calculator->application_id,
            new RuntimeException(sprintf(
                'Cannot generate a amortisation pdf from application `%s` as it doesn\'t match calculator application `%s`.',
                $application->guid,
                $calculator?->application_id,
            ))
        );

        $this->generatedAt = Date::now();
    }

    public function pdfTemplate(): string
    {
        return 'pdf.amortisation-schedule';
    }

    public function name(): string
    {
        return "amortisation-schedule-{$this->application->guid}";
    }

    public function data(): array
    {
        $input = is_null($this->calculator)
            ? AmortisationFormData::fromApplication($this->application)
            : AmortisationFormData::fromCalculator($this->calculator);

        $group = $this->application->group;

        return [
            'logoPath' => $this->applicationLogoUrl($this->application),
            'application' => $this->application,
            'calculator' => AmortisationCalculator::fromInput($input->toInput()),
            'entityName' => $group->name ?? 'No Entity Provided',
            'entityAbn' => $group->abn ?? 'No Licensee ABN Provided',
            'generatedAt' => $this->generatedAt->format('Y/m/d'),
        ];
    }

    public function pdfGenerator(): PdfGenerator
    {
        return config('features.gotenberg.enabled')
            ? PdfGenerator::Gotenberg
            : PdfGenerator::LaravelPdf;
    }
}
