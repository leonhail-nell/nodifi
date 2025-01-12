<?php

declare(strict_types=1);

namespace App\ReferralHubs\Actions\Agreement;

use App\Documents;
use App\Models\Application as Models;
use RuntimeException;

final readonly class GenerateReferralHubAgreementDocument
{
    public function __construct(
        private Documents\Documents $generator,
    ) {}

    public function __invoke(Models\ReferralHubAgreement $agreement): Models\ReferralHubAgreement
    {
        throw_if(
            is_null($agreement->referralHub->group->referralAgreementExecutors()->first()),
            RuntimeException::class
        );

        $agreementDocument = new Documents\ReferralHubAgreement($agreement);

        // Save in the hub's folder
        $path = $this->generator
            ->generatePdf($agreementDocument)
            ->save(sprintf('groups/%s/referral-hub-agreements/%s.pdf', $agreement->referralHub->group->slug, $agreementDocument->name()));

        return tap($agreement->refresh(), fn () => $agreement->update([
            'document_path' => $path,
        ]));
    }
}
