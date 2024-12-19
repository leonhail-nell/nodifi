<?php

declare(strict_types=1);

namespace App\Documents\Generators;

use App\Documents\Contracts\CanGeneratePdf;
use App\Documents\Contracts\Document;
use App\Documents\Contracts\PdfGeneratorInterface;
use App\Documents\Enums\PdfGenerator;
use App\Documents\Exceptions\DocumentGenerationFailed;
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

        $this->chromiumPdf
            ->emulatePrintMediaType()
            ->paperSize(
                width: self::A4_PAGE_WIDTH_IN_INCHES,
                height: self::A4_PAGE_HEIGHT_IN_INCHES)
            ->margins(
                top: '18mm',
                bottom: '18mm',
                left: '15mm',
                right: '15mm',
            );

        $hasHeaderTemplate = $this->view->exists($headerTemplatePath = $template.'-header');
        $hasFooterTemplate = $this->view->exists($footerTemplatePath = $template.'-footer');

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
}
