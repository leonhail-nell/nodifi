<?php

declare(strict_types=1);

namespace App\Documents;

use App\Documents\Contracts\CanGenerateDocx;
use App\Documents\Contracts\CanGeneratePdf;
use App\Documents\Contracts\Document;
use App\Documents\Exceptions\DocumentGenerationFailed;
use App\Documents\Generators\DocxGenerator;
use App\Documents\Generators\SnappyGenerator;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;

class Documents
{
    private string $contentType = '';

    private string $contentName = '';

    private string $content = '';

    public function __construct(
        private SnappyGenerator $pdfGenerator,
        private DocxGenerator $docxGenerator,
    ) {
    }

    public function generatePdf(Document&CanGeneratePdf $document)
    {
        $this->contentType = 'application/pdf';
        $this->contentName = "{$document->name()}.pdf";
        $this->content = $this->pdfGenerator->generate($document);

        return $this;
    }

    public function generateDocx(Document&CanGenerateDocx $document)
    {
        $this->contentType = 'application/docx';
        $this->contentName = "{$document->name()}.docx";
        $this->content = $this->docxGenerator->generate($document);

        return $this;
    }

    public function content(): string
    {
        $this->checkDocumentGenerated();

        return $this->content;
    }

    public function download(): Response
    {
        $this->checkDocumentGenerated();

        return new Response($this->content, 200, [
            'Content-Type' => $this->contentType,
            'Content-Disposition' => "attachment; filename=\"{$this->contentName}\"",
        ]);
    }

    public function inline(): Response
    {
        $this->checkDocumentGenerated();

        return new Response($this->content, 200, [
            'Content-Type' => $this->contentType,
            'Content-Disposition' => "inline; filename=\"{$this->contentName}\"",
        ]);
    }

    public function save(string $path): string
    {
        $this->checkDocumentGenerated();

        Storage::put($path, $this->content);

        return $path;
    }

    private function checkDocumentGenerated(): void
    {
        throw_if(
            empty($this->content) || empty($this->contentType) || empty($this->contentName),
            DocumentGenerationFailed::noDocumentGenerated()
        );
    }
}
