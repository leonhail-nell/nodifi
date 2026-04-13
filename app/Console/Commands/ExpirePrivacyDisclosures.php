<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Enums\PrivacyDisclosureStatus;
use App\Models\Application\PrivacyDisclosure;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

use function Laravel\Prompts\info;

#[Signature('expire:privacy-disclosures')]
#[Description('Mark all expiring privacy disclosures as expired')]
class ExpirePrivacyDisclosures extends Command
{
    public function handle(): void
    {
        info('Expiring privacy disclosures');

        PrivacyDisclosure::expiring()->update([
            'status' => PrivacyDisclosureStatus::Expired->name,
        ]);
    }
}
