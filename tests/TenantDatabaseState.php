<?php

namespace Tests;

use App\Tenant;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\ParallelTesting;
use SplFileInfo;
use Symfony\Component\Finder\Finder;
use Symfony\Component\Process\Process;

class TenantDatabaseState
{
    public const UNIVERSAL_TENANT_ID = 'bd8115f0-0911-4b08-abe4-ffb4e880082c';

    public static bool $initialised = false;

    public static ?Tenant $tenant;

    public static function shouldMigrate(?Tenant $tenant = null): bool
    {
        if ($tenant) {
            return true;
        }

        $calculated = static::calculateChecksum();
        $cached = static::getChecksum();

        if ($calculated === $cached) {
            return false;
        }

        static::storeChecksum($calculated);

        return true;
    }

    public static function id(): string
    {
        $token = (string) ParallelTesting::token();

        return $token ? "tenant_{$token}" : static::UNIVERSAL_TENANT_ID;
    }

    public static function name(): string
    {
        $token = (string) ParallelTesting::token();

        return 'nodifi';
    }

    public static function domain(): string
    {
        return sprintf('%s.testing.localhost', static::name());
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
            'id' => static::id(),
            'migrations' => $migrations,
            'branch' => static::getBranch(),
            'seeders' => [
                'database' => sha1_file(database_path('seeders/DatabaseSeeder.php')),
                'testing' => sha1_file(database_path('seeders/Tests/TestingSeeder.php')),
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
