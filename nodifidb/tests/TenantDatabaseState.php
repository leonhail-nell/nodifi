<?php

namespace Tests;

use Illuminate\Support\Facades\File;
use SplFileInfo;
use Stancl\Tenancy\Tenant;
use Symfony\Component\Finder\Finder;
use Symfony\Component\Process\Process;

class TenantDatabaseState
{
    public const UNIVERSAL_TENANT_ID = 'bd8115f0-0911-4b08-abe4-ffb4e880082c';

    public static bool $initialised = false;

    public static Tenant $tenant;

    public static function shouldMigrate(): bool
    {
        $calculated = static::calculateChecksum();
        $cached = static::getChecksum();

        if ($calculated === $cached) {
            return false;
        }

        static::storeChecksum($calculated);

        return true;
    }

    protected static function calculateChecksum(): string
    {
        $finder = Finder::create()
            ->in(database_path('migrations/tenant'))
            ->name('*.php')
            ->ignoreDotFiles(true)
            ->ignoreVCS(true)
            ->files();

        $migrations = array_map(
            static fn (SplFileInfo $file) => sha1_file($file->getPathname()),
            iterator_to_array($finder)
        );

        return hash('sha256', json_encode([
            'migrations' => $migrations,
            'branch' => static::getBranch(),
            'seeders' => [
                'database' => sha1_file(database_path('seeds/DatabaseSeeder.php')),
                'testing' => sha1_file(database_path('seeds/tests/TestingSeeder.php')),
            ],
        ]));
    }

    protected static function getChecksum(): ?string
    {
        if (File::missing(static::checksumFile())) {
            return null;
        }

        return File::get(static::checksumFile());
    }

    protected static function storeChecksum(string $checksum): void
    {
        File::put(static::checksumFile(), $checksum);
    }

    protected static function checksumFile(): string
    {
        if (! is_dir(storage_path())) {
            mkdir(storage_path());
        }

        return storage_path('tenant_checksum.txt');
    }

    protected static function getBranch(): string
    {
        $branch = new Process(['git', 'branch', '--show-current']);
        $branch->run();

        return $branch->getOutput();
    }
}
