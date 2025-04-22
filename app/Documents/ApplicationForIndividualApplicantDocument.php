<?php

declare(strict_types=1);

namespace App\Documents;

use App\Documents\Concerns\RendersImages;
use App\Documents\Contracts\CanGeneratePdf;
use App\Documents\Contracts\Document;
use App\Documents\Enums\PdfGenerator;
use App\Models\Application\Application;
use App\Values\Abn;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;
use RuntimeException;

class ApplicationForIndividualApplicantDocument implements CanGeneratePdf, Document
{
    use RendersImages;

    private CarbonInterface $generatedAt;

    public function __construct(
        private Application $application,
    ) {
        throw_unless(
            $application->applicant_type?->isPerson(),
            new RuntimeException(sprintf(
                'Cannot generate an individual application pdf from application `%s` as it has a `%s` applicant type.',
                $this->application->guid,
                $this->application->applicant_type ?: 'null',
            ))
        );

        $this->generatedAt = Date::now();
    }

    public function name(): string
    {
        return sprintf(
            'application-%s',
            $this->generatedAt->format('Ymd'),
        );
    }

    public function data(): array
    {
        $group = $this->application->group;

        $people = $this->application
            ->loan
            ?->childParts
            ->filter->isPeople()
            ->map->child
            ->values() ?: collect();

        $applicant = $people->first->isPrimaryApplicant();

        $assets = $people
            ->flatMap->assets
            ->unique->id
            ->values();

        $liabilities = $people
            ->flatMap->liabilities
            ->unique->id
            ->values();

        return [
            'logoPath' => $this->applicationLogoUrl($this->application),
            'licenseeName' => $group->name ?? 'No Licencee Provided',
            'licenseeAbn' => filled($group?->abn)
                ? Abn::make($group->abn)->formatted
                : 'No Licensee ABN Provided',
            'generatedAt' => $this->generatedAt->format('Y/m/d'),

            'displayBusinessSummary' => $this->application->loan?->product_type?->isForBusinessPurposes() ?: false,
            'displayAssetsAndLiabilities' => $assets->isNotEmpty() || $liabilities->isNotEmpty(),
            'displayExpenses' => $applicant?->expenses->isNotEmpty(),
            'displayReferences' => $this->application->references->isNotEmpty(),

            'application' => $this->application,
            'applicant' => $applicant,
            'people' => $people,
            'assets' => $assets,
            'liabilities' => $liabilities,
        ];
    }

    public function pdfTemplate(): string
    {
        return 'pdf.application-for-individual-applicant';
    }

    public function pdfGenerator(): PdfGenerator
    {
        return config('features.gotenberg.enabled')
            ? PdfGenerator::Gotenberg
            : PdfGenerator::LaravelPdf;
    }
}
