<?php

declare(strict_types=1);

namespace App\Documents;

use App\Documents\Concerns\RendersImages;
use App\Documents\Contracts\CanGeneratePdf;
use App\Documents\Contracts\Document;
use App\Documents\Enums\PdfGenerator;
use App\Models\Application\ReferralHubAgreement as ReferralHubAgreementModel;
use Illuminate\Support\HtmlString;
use RuntimeException;

final readonly class ReferralHubAgreement implements CanGeneratePdf, Document
{
    use RendersImages;

    public function __construct(
        private ReferralHubAgreementModel $agreement,
    ) {}

    public function name(): string
    {
        return sprintf('%s - Referral Agreement between %s and %s', $this->agreement->id, $this->agreement->referralHub->name, $this->agreement->group->name);
    }

    public function pdfTemplate(): string
    {
        return 'pdf.referral-hub-agreement';
    }

    public function data(): array
    {
        // Check we have the Referral Hub Agreement in the correct state to generate a document
        throw_if(
            is_null($this->agreement->rendered_terms)
            || is_null($this->agreement->executed_at)
            || is_null($this->agreement->executedBy)
            || is_null($this->agreement->referralHub->group->referralAgreementExecutors()->first()),
            RuntimeException::class
        );

        return [
            'title' => $this->name(),
            'logoPath' => $this->groupLogoUrl($this->agreement->referralHub->group),
            'referralHubName' => $this->agreement->referralHub->name,
            'referralHubExecutorName' => $this->agreement->referralHub->group->referralAgreementExecutors()->first()->name,
            'brokerGroupName' => $this->agreement->group->name,
            'brokerGroupExecutorName' => $this->agreement->executedBy->name,
            'executedDate' => $this->agreement->executed_at->format('d/m/Y'),
            'renderedTerms' => new HtmlString($this->agreement->rendered_terms),
            'fees' => $this->agreement->fees,
        ];
    }

    public function pdfGenerator(): PdfGenerator
    {
        return config('features.gotenberg.enabled')
            ? PdfGenerator::Gotenberg
            : PdfGenerator::LaravelPdf;
    }
}
