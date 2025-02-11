<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Console\Commands\Concerns\InteractsWithTenants;
use App\Enums\LenderSlug;
use App\Tenant;
use App\User;
use Database\Seeders\Scenarios\SubmissionScenarioSeeder;
use File;
use Illuminate\Console\Command;
use Illuminate\Support\Str;
use Illuminate\Support\Stringable;
use SplFileInfo;

use function Laravel\Prompts\search;
use function Laravel\Prompts\select;

class CreateApplicationFromScenario extends Command
{
    use InteractsWithTenants;

    protected $signature = 'seed:application-scenario';

    protected $description = 'Seed an application from a predefined scenario';

    protected Tenant $tenant;

    protected ?LenderSlug $lender;

    /** @var class-string<\Database\Seeders\Scenarios\SubmissionScenarioSeeder> */
    protected string $scenario;

    public function handle(): void
    {
        $this->tenant = $this->askForTenant('Which tenant do you want to seed an application for?');

        $this->scenario = select(
            label: 'Which scenario would you like to seed?',
            options: $this->availableScenarios()
        );

        $this->lender = LenderSlug::tryFrom(select(
            label: 'Which lender should be used?',
            options: array_merge([null => 'None'], LenderSlug::options())
        ));

        $this->tenant->run(function () {
            $owner = search(
                label: 'Who should be the application owner?',
                options: fn (string $value) => strlen($value) > 2
                    ? User::where('username', 'like', "%{$value}%")->orWhere('email', 'like', "%{$value}%")->pluck('email', 'id')->all()
                    : []
            );

            $seeder = "\\Database\\Seeders\\Scenarios\\{$this->scenario}";

            tap(new $seeder(), function (SubmissionScenarioSeeder $seeder) use ($owner) {
                $seeder->__invoke([$this->lender, User::find($owner)]);

                $this->info("Created new application {$seeder->application()->guid} ({$seeder->application()->id})");
            });
        });
    }

    private function availableScenarios(): array
    {
        return collect(File::allFiles(base_path('database/seeders/Scenarios')))
            ->map(fn (SplFileInfo $file) => Str::of($file->getFilename())->before('.php'))
            ->reject(fn (Stringable $class) => $class->is('SubmissionScenarioSeeder'))
            ->mapWithKeys(fn (Stringable $class) => [
                $class->toString() => $class->snake()->replace('_', ' ')->ucfirst()->toString(),
            ])
            ->all();
    }
}
