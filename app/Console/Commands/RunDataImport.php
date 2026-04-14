<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\DataImport\Actions\ProcessDataImport;
use App\DataImport\Exceptions\DryRunException;
use App\DataImport\Imports\DataImportReader;
use App\Models\Application\Group;
use App\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

final class RunDataImport extends Command
{
    protected $signature = 'crm:data-import:run
                            {file : Path to the XLSX file or CSV directory to import}
                            {--user= : The user ID to assign as owner}
                            {--group= : The broker group ID to assign}
                            {--dry-run : Validate the file without importing}';

    protected $description = 'Import data from a completed data import template (XLSX or CSV directory)';

    public function handle(ProcessDataImport $processor): int
    {
        $filePath = $this->argument('file');

        if (! file_exists($filePath)) {
            $this->error("File not found: {$filePath}");

            return self::FAILURE;
        }

        $user = User::find($this->option('user'));

        if (is_null($user)) {
            $this->error('User not found. Provide a valid --user ID.');

            return self::FAILURE;
        }

        $group = Group::find($this->option('group'));

        if (is_null($group)) {
            $this->error('Group not found. Provide a valid --group ID.');

            return self::FAILURE;
        }

        $isDryRun = (bool) $this->option('dry-run');

        $this->info($isDryRun ? 'Validating import file (dry run)...' : 'Running data import...');
        $this->newLine();

        try {
            $result = DB::transaction(function () use ($processor, $filePath, $user, $group, $isDryRun) {
                $result = $processor->__invoke(
                    DataImportReader::fromFile($filePath),
                    $user,
                    $group,
                    onPhase: fn (string $label) => $this->line("  {$label}"),
                );

                if ($isDryRun) {
                    // Roll back the transaction but return the result for reporting
                    throw new DryRunException($result);
                }

                return $result;
            });
        } catch (DryRunException $e) {
            $result = $e->result;
            $this->warn('Dry run complete — no data was saved.');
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

        return self::SUCCESS;
    }
}
