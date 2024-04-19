<?php

declare(strict_types=1);

namespace App\Documents;

use App\Documents\Contracts\CanGeneratePdf;
use App\Documents\Contracts\Document;
use App\Documents\Contracts\PdfGeneratorInterface;
use App\Documents\Enums\PdfGenerator;
use App\Documents\Exceptions\DocumentGenerationFailed;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;

class Documents
{
    private string $contentType = '';

    private string $contentName = '';

    private string $content = '';

    private array $pdfGenerators;

    public function __construct(
        PdfGeneratorInterface ...$pdfGenerators,
    ) {
        $this->pdfGenerators = $pdfGenerators;
    }

    public function generatePdf(Document&CanGeneratePdf $document, ?PdfGenerator $pdfGenerator = null): static
    {
        $pdfGenerator = collect($this->pdfGenerators)
            ->firstOrFail(fn (PdfGeneratorInterface $generator) => $generator->supports() === ($pdfGenerator ?: $document->pdfGenerator()));

        $this->contentType = 'application/pdf';
        $this->contentName = "{$document->name()}.pdf";
        $this->content = $pdfGenerator->generate($document);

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

        if (Storage::put($path, $this->content) === false) {
            throw DocumentGenerationFailed::fileCouldNotBeCreated();
        }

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
