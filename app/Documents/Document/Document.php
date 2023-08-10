<?php

declare(strict_types=1);

namespace App\Documents\Document;

use App\Documents\DataTransferObjects\Broker;
use App\Documents\Enums\Section;
use App\Documents\Enums\Template;
use Exception;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpWord\TemplateProcessor;
use Ramsey\Uuid\Uuid;
use RuntimeException;
use SplFileInfo;

abstract class Document
{
    protected Template $template;

    protected Broker $broker;

    protected SplFileInfo $file;

    protected array $availableSections = [
        Section::CreditLicense,
        Section::CreditLicenseTrust,
        Section::CreditRepresentative,
        Section::CreditRepresentativeTrust,
    ];

    abstract protected function map(): array;

    public function generate(string $filename = null): ?SplFileInfo
    {
        $id = Uuid::uuid4();

        $filename = $filename ?? "{$this->template->name}-{$id}.docx";

        try {
            $templateProcessor = new TemplateProcessor($this->template->template());

            foreach ($this->map() as $key => $value) {
                $templateProcessor->setValue($key, $value);
            }

            // Remove sections not required
            collect($this->availableSections)->map(fn (Section $section) => $section->value)
                ->filter(fn ($v) => ! in_array($v, $this->sections()))
                ->each(fn ($section) => $templateProcessor->cloneBlock($section, 0)); // deleteBlock does not work.

            // Remove tags surrounding required section
            collect($this->sections())
                ->each(fn ($section) => $templateProcessor->setValue($section, ''))
                ->each(fn ($section) => $templateProcessor->setValue("/{$section}", ''));

            $templateProcessor->saveAs("{$filename}");

            return $this->file = new SplFileInfo(base_path($filename));
        } catch (Exception $e) {
            Log::error('Unable to generate document {template}: {message}', [
                'template' => $this->template->name,
                'message' => $e->getMessage(),
            ]);
        }

        return null;
    }

    public function contents(): string|false
    {
        if (! isset($this->file) || ($path = $this->file()->getRealPath()) === false) {
            return false;
        }

        return file_get_contents($path);
    }

    /**
     * @throws \RuntimeException
     */
    public function file(): SplFileInfo
    {
        if (! isset($this->file)) {
            throw new RuntimeException('Document has not yet been generated');
        }

        return $this->file;
    }

    public function sections(): array
    {
        return array_keys(array_filter([
            Section::CreditRepresentativeTrust->value => ($this->broker->crn && $this->broker->trust),
            Section::CreditRepresentative->value => ($this->broker->crn && ! $this->broker->trust),
            Section::CreditLicense->value => ($this->broker->acl && ! $this->broker->trust),
            Section::CreditLicenseTrust->value => ($this->broker->acl && $this->broker->trust),
        ]));
    }

    /**
     * Whenever this class is destroyed, remove the file if it was created.
     * Minimises risk of user PII sitting in the app's base path forever.
     */
    public function __destruct()
    {
        if (isset($this->file) && ($path = $this->file->getRealPath()) !== false) {
            unlink($path);
        }
    }
}
