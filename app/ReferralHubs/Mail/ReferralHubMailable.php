<?php

declare(strict_types=1);

namespace App\ReferralHubs\Mail;

use App\Enums\Crm;
use App\Models\Application\ReferralHub;
use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

abstract class ReferralHubMailable extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public ReferralHub $referralHub,
        public User $referredBy,
    ) {
    }

    protected function resolveRedirectUrl(string $urlPath = ''): string
    {
        if ($this->referredBy->defaultGroup->crm === Crm::MyCRM) {
            return config('services.mycrm.marketplace.url');
        }

        return sprintf('%s%s', config('app.afx_domains')[0], $urlPath);
    }
}
