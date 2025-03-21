<?php

declare(strict_types=1);

namespace App\Documents;

use App\Documents\Contracts\CanGeneratePdf;
use App\Documents\Contracts\Document;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Person;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Storage;

class PrivacyDisclosure implements CanGeneratePdf, Document
{
    use DefaultPdfGenerator;

    public function __construct(
        private Application $application,
        private Person|Business $applicant,
        private string $partnerLegalEntityName,
        private string $partnerAbn,
        private string $partnerFullAddress,
        private string $partnerPhone,
    ) {}

    public function pdfTemplate(): string
    {
        return 'pdf.privacy-disclosure-statement-and-consent';
    }

    public function name(): string
    {
        return "Privacy Disclosure Statement and Consent for Application {$this->application->applicationName()} and Applicant {$this->applicant->name()}";
    }

    public function data(): array
    {
        return [
            'logoPath' => $this->application->group?->settings->theme->logoPath
                ? Storage::path($this->application->group->settings->theme->logoPath)
                : resource_path('/img/logos/lmgaf.png'),
            'currentDate' => Date::now()->format('d-m-Y'),
            'partnerLegalEntityName' => $this->partnerLegalEntityName,
            'partnerAbn' => $this->partnerAbn,
            'partnerFullAddress' => $this->partnerFullAddress,
            'partnerPhone' => $this->partnerPhone,
            'customerName' => $this->applicant->name(),
            'lenders' => $this->application->group?->lendersForPrivacy,
        ];
    }
}
