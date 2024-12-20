<?php

declare(strict_types=1);

namespace App\Documents;

use App\Documents\Concerns\RendersImages;
use App\Documents\Contracts\CanGeneratePdf;
use App\Documents\Contracts\Document;
use App\Documents\DataTransferObjects\ApplicationForBusiness\ConfigData;
use App\Documents\Enums\PdfGenerator;
use App\Models\Application\Application;
use App\Nodifi\Support\PartTree\PartTree;
use App\Values\Abn;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;
use RuntimeException;

class ApplicationForBusinessApplicantDocument implements CanGeneratePdf, Document
{
    use RendersImages;

    private CarbonInterface $generatedAt;

    public function __construct(
        private Application $application,
        private ConfigData $config,
    ) {
        throw_unless(
            $application->applicant_type?->isBusiness(),
            new RuntimeException(sprintf(
                'Cannot generate a business application pdf from application `%s` as it has a `%s` applicant type.',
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

        $tree = PartTree::make($this->application);

        return [
            'config' => $this->config,
            'logoPath' => $this->applicationLogoUrl($this->application),
            'licenseeName' => $group->name ?? 'No Licencee Provided',
            'licenseeAbn' => filled($group?->abn)
                ? Abn::make($group->abn)->formatted
                : 'No Licensee ABN Provided',
            'generatedAt' => $this->generatedAt->format('Y/m/d'),

            'application' => $this->application,
            'hasReferences' => $this->application->references->isNotEmpty(),
            'structures' => collect()
                ->pushWhen(filled($primary = $tree->primaryStructure()), $primary)
                ->push(...$tree->specialPurposeVehicles()),
            'businesses' => $tree->businesses(),
            'people' => $tree->people(),
        ];
    }

    public function pdfTemplate(): string
    {
        return 'pdf.application-for-business-applicant';
    }

    public function pdfGenerator(): PdfGenerator
    {
        return config('features.gotenberg.enabled')
            ? PdfGenerator::Gotenberg
            : PdfGenerator::LaravelPdf;
    }
}
