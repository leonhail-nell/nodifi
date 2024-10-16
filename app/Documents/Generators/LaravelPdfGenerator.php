<?php

declare(strict_types=1);

namespace App\Documents\Generators;

use App\Documents\Contracts\CanGeneratePdf;
use App\Documents\Contracts\Document;
use App\Documents\Contracts\PdfGeneratorInterface;
use App\Documents\Enums\PdfGenerator;
use App\Documents\Exceptions\DocumentGenerationFailed;
use Illuminate\Contracts\View\Factory;
use Spatie\Browsershot\Browsershot;
use Spatie\LaravelPdf\Enums\Format;
use Spatie\LaravelPdf\PdfBuilder;

class LaravelPdfGenerator implements PdfGeneratorInterface
{
    private const DEFAULT_PUPPETEER_ARGS = ['--disable-web-security', '--no-sandbox', '--disable-gpu'];

    public function __construct(
        private PdfBuilder $pdfBuilder,
        private Factory $view,
    ) {}

    public function generate(Document&CanGeneratePdf $document): string
    {
        throw_unless(
            $this->view->exists($template = $document->pdfTemplate()),
            DocumentGenerationFailed::templateDoesNotExist($document::class, $template)
        );

        $pdfBuilder = $this->pdfBuilder->view($template, $document->data())
            ->format(Format::A4)
            ->margins(
                top: 18,
                right: 15,
                bottom: 18,
                left: 15,
            )
            ->withBrowsershot(function (Browsershot $browsershot) {
                $args = self::DEFAULT_PUPPETEER_ARGS;

                if (config('puppeteer.chrome_profile_path')) {
                    $args[] = sprintf('--user-data-dir=%s', config('puppeteer.chrome_profile_path'));
                }

                $browsershot->newHeadless();
                $browsershot->setOption('args', $args);
                $browsershot->setNodeBinary(config('puppeteer.node_binary_path'));
                $browsershot->setNpmBinary(config('puppeteer.npm_binary_path'));
                $browsershot->setChromePath(config('puppeteer.chrome_executable_path'));
            });

        $hasHeaderTemplate = $this->view->exists($headerTemplatePath = $template.'-header');
        $hasFooterTemplate = $this->view->exists($footerTemplatePath = $template.'-footer');

        if ($hasHeaderTemplate) {
            $pdfBuilder = $pdfBuilder->headerView($headerTemplatePath, $document->data());
        }

        if ($hasFooterTemplate) {
            $pdfBuilder = $pdfBuilder->footerView($footerTemplatePath, $document->data());
        }

        return base64_decode($pdfBuilder->base64());
    }

    public function supports(): PdfGenerator
    {
        return PdfGenerator::LaravelPdf;
    }
}
