<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\DataImport\Actions\ProcessDataImport;
use App\DataImport\Aggregators\Finsure\FinsureMapper;
use App\DataImport\Contracts\ImportDataProvider;
use App\DataImport\Exceptions\DryRunException;
use App\DataImport\Exports\Sheets\LookupsSheet;
use App\DataImport\Imports\DataImportReader;
use App\Models\Application\Group;
use App\User;
use Closure;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

final class ImportFinsure extends Command
{
    protected $signature = 'crm:data-import:finsure
                            {file : Path to the Finsure CSV file to import}
                            {group : The destination broker group ID}
                            {--commit : Execute the import (default is dry-run preview)}';

    protected $description = 'Import data from a Finsure (Finestream) CSV export into a broker group';

    public function handle(ProcessDataImport $processor): int
    {
        $filePath = $this->argument('file');

        if (! file_exists($filePath)) {
            $this->error("File not found: {$filePath}");

            return self::FAILURE;
        }

        $group = Group::find($this->argument('group'));

        if (is_null($group)) {
            $this->error('Group not found. Provide a valid group ID.');

            return self::FAILURE;
        }

        $user = $group->users()->where('active', true)->first()
            ?? $group->users()->first();

        if (is_null($user)) {
            $this->error("Group [{$group->id}] has no users — cannot resolve an owner.");

            return self::FAILURE;
        }

        $this->info("Owner resolved to: {$user->name} (ID: {$user->id})");
        $this->newLine();

        $overallStart = microtime(true);

        $mapper = $this->timed('Reading CSV', fn () => FinsureMapper::fromCsv($filePath));
        $xlsxPath = $this->writeNormalisedXlsx($mapper);

        if (blank($xlsxPath)) {
            return self::FAILURE;
        }

        $this->line(sprintf('  Total: %.1fs', microtime(true) - $overallStart));
        $this->info("Normalised XLSX written to: {$xlsxPath}");
        $this->newLine();

        if (! $this->option('commit')) {
            $this->warn('Dry run — no data was imported. Use --commit to execute.');

            return self::SUCCESS;
        }

        return $this->commit($processor, $xlsxPath, $user, $group);
    }

    private function commit(
        ProcessDataImport $processor,
        string $xlsxPath,
        User $user,
        Group $group,
    ): int {
        $this->info('Running Finsure import...');
        $this->newLine();

        try {
            $result = DB::transaction(function () use ($processor, $xlsxPath, $user, $group) {
                return $processor->__invoke(
                    DataImportReader::fromFile($xlsxPath),
                    $user,
                    $group,
                    onPhase: fn (string $label) => $this->line("  {$label}"),
                );
            });
        } catch (DryRunException $e) {
            $result = $e->result;
        }

        $this->newLine();
        $this->info('Summary: '.$result->summary());

        if (count($result->warnings) > 0) {
            $this->newLine();
            $this->warn('Warnings:');

            foreach ($result->warnings as $warning) {
                $this->warn("  ⚠ {$warning}");
            }
        }

        if ($result->hasErrors()) {
            $this->newLine();
            $this->error('Errors:');

            foreach ($result->errors as $error) {
                $this->error("  ✗ {$error}");
            }

            return self::FAILURE;
        }

        $this->newLine();
        $this->info('Import completed successfully.');
        $this->info("You may want to run: php artisan crm:reconcile-application-contacts {$group->id}");

        return self::SUCCESS;
    }

    private function writeNormalisedXlsx(ImportDataProvider $provider): string
    {
        $inputPath = $this->argument('file');
        $basename = pathinfo($inputPath, PATHINFO_FILENAME);
        $relativePath = "{$basename}-import.xlsx";

        $templatePath = Storage::disk('local')->path('data-import-template.xlsx');

        if (! file_exists($templatePath)) {
            $this->error('Template not found. Run: php artisan crm:data-import:template');

            return '';
        }

        $outputPath = Storage::disk('local')->path($relativePath);
        copy($templatePath, $outputPath);

        $this->getOutput()->write('    Loading template... ');
        $t = microtime(true);
        $spreadsheet = IOFactory::load($outputPath);
        $this->getOutput()->writeln(sprintf('<comment>%.1fs</comment>', microtime(true) - $t));

        $sheetData = [
            'Individuals' => $provider->individuals(),
            'Organisations' => $provider->organisations(),
            'Applications' => $provider->applications(),
            'People' => $provider->people(),
            'Businesses' => $provider->businesses(),
            'Purchases' => $provider->purchases(),
        ];

        foreach ($sheetData as $title => $rows) {
            $sheet = $spreadsheet->getSheetByName($title);

            if (is_null($sheet) || $rows->isEmpty()) {
                $this->line("    {$title}: empty");

                continue;
            }

            $this->getOutput()->write("    {$title} ({$rows->count()} rows)... ");
            $t = microtime(true);

            $headings = $this->readHeadings($sheet);
            $data = $rows->map(fn (array $row): array => collect($headings)->map(function (string $heading) use ($row): string {
                $value = $row[$heading] ?? '';

                return is_array($value) ? implode(', ', $value) : (string) $value;
            })->all())->all();

            $sheet->fromArray($data, null, 'A2');

            foreach (range('A', $sheet->getHighestColumn()) as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(false)->setWidth(20);
            }

            $this->getOutput()->writeln(sprintf('<comment>%.1fs</comment>', microtime(true) - $t));
        }

        $this->getOutput()->write('    Reference dropdowns... ');
        $t = microtime(true);
        $this->addDisplayLabelsToLookups($spreadsheet, $sheetData['Individuals'], $sheetData['Organisations']);
        $this->getOutput()->writeln(sprintf('<comment>%.1fs</comment>', microtime(true) - $t));

        $this->getOutput()->write('    Saving... ');
        $t = microtime(true);
        $spreadsheet->setActiveSheetIndex(0);
        (new Xlsx($spreadsheet))->save($outputPath);
        $spreadsheet->disconnectWorksheets();
        $this->getOutput()->writeln(sprintf('<comment>%.1fs</comment>', microtime(true) - $t));

        // Print summary table
        $this->newLine();
        $this->table(
            ['Entity', 'Count'],
            collect($sheetData)->map(fn (Collection $rows, string $title) => [$title, $rows->count()])->values()->all(),
        );

        return $outputPath;
    }

    /**
     * Read column headings from the first row of a worksheet.
     *
     * @return list<string>
     */
    private function readHeadings(Worksheet $sheet): array
    {
        $headings = [];

        foreach ($sheet->getRowIterator(1, 1)->current()->getCellIterator() as $cell) {
            $value = $cell->getValue();

            if (is_null($value)) {
                break;
            }

            $headings[] = (string) $value;
        }

        return $headings;
    }

    /**
     * Add "Name (REF)" label columns to the Lookups sheet for use as
     * reference dropdown sources.
     */
    private function addDisplayLabelsToLookups(
        Spreadsheet $spreadsheet,
        Collection $individuals,
        Collection $organisations,
    ): void {
        $lookupsSheet = $spreadsheet->getSheetByName('Lookups');

        if (is_null($lookupsSheet)) {
            return;
        }

        $existingCols = count(LookupsSheet::allLists());
        $col = $existingCols + 1;

        $labelSets = [
            'Individuals' => $individuals->map(fn (array $row): string => trim(($row['first_name'] ?? '').' '.($row['last_name'] ?? '')).' ('.($row['external_reference'] ?? '').')')->values()->all(),
            'Organisations' => $organisations->map(fn (array $row): string => trim(($row['legal_name'] ?? $row['business_name'] ?? '')).' ('.($row['external_reference'] ?? '').')')->values()->all(),
        ];

        foreach ($labelSets as $name => $labels) {
            if (empty($labels)) {
                continue;
            }

            $colLetter = chr(min(64 + $col, 255));
            $lookupsSheet->setCellValue("{$colLetter}1", "{$name} Labels");
            $lookupsSheet->getStyle("{$colLetter}1")->getFont()->setBold(true);

            foreach ($labels as $rowIndex => $label) {
                $lookupsSheet->setCellValue($colLetter.($rowIndex + 2), $label);
            }

            $range = "Lookups!\${$colLetter}\$2:\${$colLetter}\$".(count($labels) + 1);
            $this->applyLabelDropdowns($spreadsheet, $name, $range);

            $col++;
        }
    }

    /**
     * Apply display label dropdowns to sheets that reference the given source.
     */
    private function applyLabelDropdowns(
        Spreadsheet $spreadsheet,
        string $sourceSheet,
        string $labelRange,
    ): void {
        $refHeadings = match ($sourceSheet) {
            'Individuals' => ['individual_external_reference', 'referrer_individual_external_reference'],
            'Organisations' => ['organisation_external_reference', 'referrer_organisation_external_reference', 'parent_external_reference'],
            default => [],
        };

        foreach ($spreadsheet->getWorksheetIterator() as $sheet) {
            if ($sheet->getTitle() === 'Lookups') {
                continue;
            }

            $headings = $this->readHeadings($sheet);

            collect($headings)
                ->filter(fn (string $heading): bool => in_array($heading, $refHeadings, true))
                ->each(function (string $heading, int $colIndex) use ($sheet, $labelRange): void {
                    $colLetter = chr(max(0, min(65 + $colIndex, 255)));
                    $endRow = max($sheet->getHighestDataRow(), 2);

                    $validation = new DataValidation();
                    $validation->setType(DataValidation::TYPE_LIST);
                    $validation->setAllowBlank(true);
                    $validation->setShowDropDown(true);
                    $validation->setFormula1($labelRange);

                    $sheet->setDataValidation("{$colLetter}2:{$colLetter}{$endRow}", $validation);
                });
        }
    }

    /**
     * @template T
     *
     * @param  Closure(): T  $callback
     * @return T
     */
    private function timed(string $label, Closure $callback): mixed
    {
        $this->getOutput()->write("  {$label}... ");
        $start = microtime(true);
        $result = $callback();
        $this->getOutput()->writeln(sprintf('<comment>%.1fs</comment>', microtime(true) - $start));

        return $result;
    }
}
