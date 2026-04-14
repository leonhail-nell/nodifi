<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\DataImport\Exports\DataImportTemplateExport;
use Illuminate\Console\Command;
use Maatwebsite\Excel\Facades\Excel;

final class GenerateDataImportTemplate extends Command
{
    protected $signature = 'crm:data-import:template
                            {path? : The output file path (default: storage/app/data-import-template.xlsx)}';

    protected $description = 'Generate the data import XLSX template for brokers';

    public function handle(): int
    {
        $path = $this->argument('path') ?? 'data-import-template.xlsx';

        $this->info('Generating data import template...');

        Excel::store(new DataImportTemplateExport(), $path, 'local');

        $fullPath = storage_path("app/{$path}");

        $this->info("Template generated: {$fullPath}");

        return self::SUCCESS;
    }
}
