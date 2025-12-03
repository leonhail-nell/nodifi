<?php

declare(strict_types=1);

namespace App\Documents;

use App\Documents\Concerns\RendersImages;
use App\Documents\Contracts\CanGeneratePdf;
use App\Documents\Contracts\Document;
use App\Documents\Enums\PdfGenerator;
use App\Models\Application\Application;
use App\Nodifi\Support\PartTree\PartTree;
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
        $tree = PartTree::make($this->application);

        $group = $this->application->group;

        $people = $tree->people()->values();

        $guarantorBusinesses = $tree->businesses()
            ->filter->guarantors()
            ->values();
        $showGuarantorBusinesses = $guarantorBusinesses->isNotEmpty() && $this->application->isCommercialIndividual();

        $applicant = $people->first->isPrimaryApplicant();

        $assets = $people
            ->flatMap->assets
            ->unique->id
            ->values();

        $liabilities = $people
            ->flatMap->liabilities
            ->unique->id
            ->values();

        $structures = $this->application->loan?->guarantors() ?
            collect($this->application->loan->guarantors()) :
                collect();
        $displayStructures = $structures->isNotEmpty() && $this->application->isCommercialIndividual();
        $guarantorAndRelatedPeople = $tree->people()
            ->slice(1)
            ->values();
        $showGuarantorAndRelatedPeople = $guarantorAndRelatedPeople->isNotEmpty() && $this->application->isCommercialIndividual();

        return [
            'logoPath' => $this->groupDocumentLogoUrl($group),
            'licenseeName' => $group->name ?? 'No Licencee Provided',
            'licenseeAbn' => filled($group?->abn)
                ? Abn::make($group->abn)->formatted
                : 'No Licensee ABN Provided',
            'generatedAt' => $this->generatedAt->format('Y/m/d'),

            'displayBusinessSummary' => $this->application->loan?->product_type?->isForBusinessPurposes() ?: false,
            'displayAssetsAndLiabilities' => $assets->isNotEmpty() || $liabilities->isNotEmpty(),
            'displayExpenses' => $applicant?->expenses->isNotEmpty(),
            'displayReferences' => $this->application->references->isNotEmpty(),

            'isCommercialIndividual' => $this->application->isCommercialIndividual(),
            'displayStructures' => $displayStructures,
            'structures' => $structures,
            'showGuarantorBusinesses' => $showGuarantorBusinesses,
            'guarantorBusinesses' => $guarantorBusinesses,

            'application' => $this->application,
            'applicant' => $applicant,
            'people' => $people,
            'assets' => $assets,
            'liabilities' => $liabilities,

            'guarantorAndRelatedPeople' => $guarantorAndRelatedPeople,
            'showGuarantorAndRelatedPeople' => $showGuarantorAndRelatedPeople,
        ];
    }

    public function pdfTemplate(): string
    {
        return 'pdf.application-for-individual-applicant';
    }

    public function pdfGenerator(): PdfGenerator
    {
        return PdfGenerator::Gotenberg;
    }
}
