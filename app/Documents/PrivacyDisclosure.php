<?php

declare(strict_types=1);

namespace App\Documents;

use App\Documents\Concerns\RendersImages;
use App\Documents\Contracts\CanGeneratePdf;
use App\Documents\Contracts\Document;
use App\Documents\Enums\PdfGenerator;
use App\Enums\Applications\ApplicationFormType;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Group;
use App\Models\Application\Person;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;

class PrivacyDisclosure implements CanGeneratePdf, Document
{
    use RendersImages;

    public ?string $logoUrl = null;

    /**
     * @param  \Illuminate\Support\Collection<int, \App\Models\Application\Lender>  $lenders
     */
    public function __construct(
        private readonly string $applicantName,
        private readonly string $partnerLegalEntityName,
        private readonly string $partnerAbn,
        private readonly string $partnerFullAddress,
        private readonly string $partnerPhone,
        private readonly Collection $lenders,
        private readonly bool $isCommercial = false,
        private ?string $dateSigned = null,
        private ?string $signature = null,
        private ?string $currentDate = null,
    ) {
        $this->dateSigned = filled($this->dateSigned) ? $this->dateSigned : '[[d|1]]';
        $this->signature = filled($this->signature) ? $this->signature : '[[s|1]]';
        $this->currentDate = filled($this->currentDate) ? $this->currentDate : Date::now()->format('d-m-Y');
    }

    public static function forApplicationApplicant(
        Application $application,
        Person|Business $applicant,
        string $partnerLegalEntityName,
        string $partnerAbn,
        string $partnerFullAddress,
        string $partnerPhone,
    ) {
        $privacy = new self(
            applicantName: $applicant->display_name,
            partnerLegalEntityName: $partnerLegalEntityName,
            partnerAbn: $partnerAbn,
            partnerFullAddress: $partnerFullAddress,
            partnerPhone: $partnerPhone,
            lenders: $application->group?->lendersForPrivacy ?: collect(),
            isCommercial: $application->application_form_type === ApplicationFormType::Commercial,
        );

        $privacy->logoUrl = $privacy->groupDocumentLogoUrl($application->group);

        return $privacy;
    }

    public static function forExternalCollaborator(
        Group $partner,
        string $applicantName,
        ?string $dateSigned = null,
        ?string $signature = null,
        ?string $currentDate = null,
    ): self {
        $privacy = new self(
            applicantName: $applicantName,
            partnerLegalEntityName: $partner->legal_name,
            partnerAbn: $partner->abn ?: 'N/A',
            partnerFullAddress: $partner->address ?: 'N/A',
            partnerPhone: $partner->phone ?: 'N/A',
            lenders: $partner->lendersForPrivacy,
            dateSigned: $dateSigned,
            signature: $signature,
            currentDate: $currentDate,
        );

        $privacy->logoUrl = $privacy->groupLogoUrl($partner);

        return $privacy;
    }

    public function pdfTemplate(): string
    {
        return 'pdf.privacy-disclosure-statement-and-consent';
    }

    public function name(): string
    {
        return "Privacy Disclosure Statement and Consent for Applicant {$this->applicantName}";
    }

    public function data(): array
    {
        return [
            'logoPath' => $this->logoUrl,
            'currentDate' => $this->currentDate,
            'partnerLegalEntityName' => $this->partnerLegalEntityName,
            'partnerAbn' => $this->partnerAbn,
            'partnerFullAddress' => $this->partnerFullAddress,
            'partnerPhone' => $this->partnerPhone,
            'lenders' => $this->lenders,
            'customerName' => $this->applicantName,
            'dateSigned' => $this->dateSigned,
            'signature' => $this->signature,
            'isCommercial' => $this->isCommercial,
        ];
    }

    public function pdfGenerator(): PdfGenerator
    {
        return PdfGenerator::Gotenberg;
    }
}
