<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Enums\PrivacyDisclosureStatus;
use App\Models\Application\PrivacyDisclosure;
use App\Tenant;
use Illuminate\Console\Command;

use function Laravel\Prompts\info;

class ExpirePrivacyDisclosures extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'expire:privacy-disclosures';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Mark all expiring privacy disclosures as expired';

    public function handle(): void
    {
        tenancy()->query()->each(function (Tenant $tenant) {
            info("Expiring privacy disclosures for tenant {$tenant->name} [{$tenant->id}]");

            $tenant->run(fn () => PrivacyDisclosure::expiring()->update([
                'status' => PrivacyDisclosureStatus::Expired->name,
            ]));
        });
    }
}
