<?php

declare(strict_types=1);

namespace App\Documents\Generators;

use App\Documents\BrokerageAndOriginationFeeInvoice;
use App\Documents\Contracts\CanGeneratePdf;
use App\Documents\Contracts\Document;
use App\Documents\Contracts\PdfGeneratorInterface;
use App\Documents\DynamicDocument;
use App\Documents\Enums\PdfGenerator;
use App\Documents\Exceptions\DocumentGenerationFailed;
use App\Documents\MyCRMCreditGuideAndQuote;
use App\Documents\MyCRMCreditProposalDisclosureDocument;
use App\Documents\PrivacyDisclosure;
use Gotenberg\Gotenberg;
use Gotenberg\Modules\ChromiumPdf;
use Gotenberg\Stream;
use Illuminate\Contracts\View\Factory;

final readonly class GotenbergGenerator implements PdfGeneratorInterface
{
    private const float A4_PAGE_WIDTH_IN_INCHES = 8.27;

    private const float A4_PAGE_HEIGHT_IN_INCHES = 11.7;

    public function __construct(
        private ChromiumPdf $chromiumPdf,
        private Factory $view,
    ) {}

    public function generate(Document&CanGeneratePdf $document): string
    {
        throw_unless(
            $this->view->exists($template = $document->pdfTemplate()),
            DocumentGenerationFailed::templateDoesNotExist($document::class, $template)
        );

        $hasHeaderTemplate = $this->view->exists($headerTemplatePath = $template.'-header');
        $hasFooterTemplate = $this->view->exists($footerTemplatePath = $template.'-footer');

        $this->configureChromiumPdf($document, $hasHeaderTemplate, $hasFooterTemplate);

        if ($hasHeaderTemplate) {
            $headerHtml = $this->view->make($headerTemplatePath, $document->data())->render();
            $this->chromiumPdf->header(Stream::string('header', $headerHtml));
        }

        if ($hasFooterTemplate) {
            $footerHtml = $this->view->make($footerTemplatePath, $document->data())->render();
            $this->chromiumPdf->footer(Stream::string('footer', $footerHtml));
        }

        $bodyHtml = $this->view->make($template, $document->data())->render();

        $result = Gotenberg::send($this->chromiumPdf->html(Stream::string('body', $bodyHtml)));

        return $result->getBody()->getContents();
    }

    public function supports(): PdfGenerator
    {
        return PdfGenerator::Gotenberg;
    }

    private function configureChromiumPdf(Document $document, bool $hasHeaderTemplate = false, bool $hasFooterTemplate = false): void
    {
        $this->chromiumPdf
            ->emulatePrintMediaType()
            ->paperSize(
                width: self::A4_PAGE_WIDTH_IN_INCHES,
                height: self::A4_PAGE_HEIGHT_IN_INCHES
            );

        match ($document::class) {
            BrokerageAndOriginationFeeInvoice::class,
            PrivacyDisclosure::class,
            MyCRMCreditGuideAndQuote::class,
            MyCRMCreditProposalDisclosureDocument::class => $this->configureLegacyDocuments($hasHeaderTemplate, $hasFooterTemplate),
            DynamicDocument::class => $this->configureDynamicDocument(),
            default => $this->configureModernDocuments(),
        };
    }

    private function configureModernDocuments(): void
    {
        $this->chromiumPdf
            ->margins(
                top: '18mm',
                bottom: '18mm',
                left: '10mm',
                right: '10mm',
            );
    }

    private function configureLegacyDocuments(bool $hasHeaderTemplate, bool $hasFooterTemplate): void
    {
        $this->chromiumPdf
            ->scale(1.33)
            ->margins(
                top: $hasHeaderTemplate ? '33mm' : '0mm',
                bottom: $hasFooterTemplate ? '25mm' : '0mm',
                left: '0mm',
                right: '0mm',
            );
    }

    private function configureDynamicDocument(): void
    {
        $this->chromiumPdf
            ->margins(
                top: '0mm',
                bottom: '0mm',
                left: '0mm',
                right: '0mm',
            );
    }
}
