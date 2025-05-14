<?php

declare(strict_types=1);

namespace App\ReferralHubs\Mail;

use App\Enums\Crm;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreement;
use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Queue\SerializesModels;

abstract class ReferralHubMailable extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public ReferralHub $referralHub,
        public Group $group,
        public ?User $requestedBy = null,
        public ?ReferralHubAgreement $agreement = null,
        public bool $forMlp = false,
    ) {}

    protected function resolveRedirectUrl(string $urlPath = ''): string
    {
        if ($this->group->crm === Crm::MyCRM) {
            return config('services.mycrm.marketplace.url');
        }

        return sprintf('%s%s', config('app.afx_domains')[0], $urlPath);
    }

    protected function getButtonLabel(): string
    {
        if ($this->group->crm === Crm::MyCRM) {
            return 'Go To MyCRM';
        }

        return 'View Agreement';
    }

    protected function getFromAddress(): Address
    {
        return new Address(config('mail.from.afx.address'), config('mail.from.afx.name'));
    }
}
