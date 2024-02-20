<?php

declare(strict_types=1);

namespace App\Nodifi\FillApplication;

use App\Models\Application\Application;
use App\Models\Application\KycLookup;
use App\Models\Application\Loan;
use App\Nodifi\Enum\Kinds\Loan as LoanKind;
use App\Nodifi\Enum\Kyc\Source;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\SimpleKyc\Verify\Contracts\Client;
use Illuminate\Contracts\Database\Eloquent\Builder;

class ExistingSimpleKyc extends SimpleKyc
{
    private ?int $group;

    private KycLookup $kycLookup;

    public function __construct(
        Client $client,
        protected string $applicationGuid,
        array $parameters,
    ) {
        $this->kycLookup = KycLookup::with([
            'owner' => fn (Builder $query) => $query->with('groups:id'),
        ])->where('guid', $parameters['kycLookup'])->firstOrFail();

        $this->group = $parameters['group'] ?? null;

        $this->createApplication();

        parent::__construct($client, $this->applicationGuid, [
            'abn' => $this->kycLookup->abn,
            'acn' => $this->kycLookup->acn,
        ]);
    }

    private function createApplication(): void
    {
        $this->application = tap($this->kycLookup->owner->ownedApplications()->create([
            'guid' => $this->applicationGuid,
            'source_external_reference' => vsprintf('KYC-%s-%s', [
                Source::SimpleKyc->name,
                $this->kycLookup->guid,
            ]),
        ]), function (Application $application) {
            $application->group()->associate(
                $this->group ?: $this->kycLookup->owner->groups->first()
            )->save();

            tap($application->loan()->create([
                'finance_for_business_purposes' => 'Yes',
                'loan_type' => (string) LoanType::assetFinance(),
            ]), function (Loan $loan) {
                $loan->kind()->associate(
                    (string) LoanKind::company()
                )->save();
            });

            $application->load($this->relationships);
        });
    }

    protected function retrieveData(): self
    {
        $this->getApplicationDataResponse = $this->client->getApplicationData(
            $this->kycLookup->external_reference
        );

        return $this;
    }
}
