<?php

declare(strict_types=1);

namespace App\Documents\Generators;

use App\Documents\Contracts\CanGeneratePdf;
use App\Documents\Contracts\Document;
use App\Documents\Contracts\PdfGeneratorInterface;
use App\Documents\Enums\PdfGenerator;
use App\Documents\Exceptions\DocumentGenerationFailed;
use Barryvdh\Snappy\PdfWrapper;
use Illuminate\Contracts\View\Factory;

class SnappyGenerator implements PdfGeneratorInterface
{
    public function __construct(
        private PdfWrapper $snappyPdf,
        private Factory $view,
    ) {
    }

    public function generate(Document&CanGeneratePdf $document): string
    {
        throw_unless(
            $this->view->exists($template = $document->pdfTemplate()),
            DocumentGenerationFailed::templateDoesNotExist($document::class, $template)
        );

        $footerTemplate = sprintf('%s-footer', $template);
        $headerTemplate = sprintf('%s-header', $template);

        // wkhtmltopdf requires a footer html file present on disk to generate a
        // pdf. This creates a temporary one we will delete when we're done.
        $tmpfileForFooter = tmpfile();
        $tmpfileForHeader = tmpfile();

        try {
            $data = $document->data();

            $pathToFooter = $this->renderTemplateToFile(
                $tmpfileForFooter,
                $footerTemplate,
                $data
            );

            $pathToHeader = $this->renderTemplateToFile(
                $tmpfileForHeader,
                $headerTemplate,
                $data
            );

            return $this->snappyPdf
                ->loadView($template, $data)
                ->setPaper('a4')
                ->setOption('margin-right', 0)
                ->setOption('margin-left', 0)
                ->setOption('margin-top', strlen($pathToHeader) ? 33 : 0)
                ->setOption('margin-bottom', strlen($pathToFooter) ? 25 : 0)
                ->setOption('dpi', 300)
                ->setOption('disable-smart-shrinking', true)
                ->setOption('enable-local-file-access', true)
                ->setOption('zoom', 1.33)
                ->setOption('footer-html', $pathToFooter)
                ->setOption('header-html', $pathToHeader)
                ->output();
        } finally {
            fclose($tmpfileForFooter);
            fclose($tmpfileForHeader);
        }
    }

    private function renderTemplateToFile($file, string $template, array $data): string
    {
        if (! $this->view->exists($template)) {
            return '';
        }

        $currentPath = stream_get_meta_data($file)['uri'];

        // wkhtmltopdf requires a .html file so we rename it as we write to it.
        return tap(
            sprintf('%s.html', $currentPath),
            function ($path) use ($currentPath, $file, $template, $data) {
                rename($currentPath, $path);
                fwrite($file, $this->view->make($template, $data)->render());
            }
        );
    }

    public function supports(): PdfGenerator
    {
        return PdfGenerator::Snappy;
    }
}
