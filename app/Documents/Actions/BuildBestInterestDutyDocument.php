<?php

declare(strict_types=1);

namespace App\Documents\Actions;

use App\Documents\BestInterestDutyDocument;
use App\Documents\Concerns\RendersImages;
use App\Documents\DataTransferObjects\BestInterestDuty\Account;
use App\Documents\DataTransferObjects\BestInterestDuty\Broker;
use App\Documents\DataTransferObjects\BestInterestDuty\FullTransparencyPartOne;
use App\Documents\DataTransferObjects\BestInterestDuty\Licensee;
use App\Documents\DataTransferObjects\BestInterestDuty\SelectedProduct;
use App\Documents\DataTransferObjects\BestInterestDuty\YourBroker;
use App\Models\Application\Application;
use App\Models\Application\BidLender;
use App\Models\Application\Person;
use App\MyCRM\MyCrm;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;
use Illuminate\Support\Str;
use RuntimeException;

final readonly class BuildBestInterestDutyDocument
{
    use RendersImages;

    public function __construct(protected MyCrm $mycrm) {}

    public function __invoke(Application $application): BestInterestDutyDocument
    {
        throw_if(
            is_null($application->bid) || is_null($application->bid->primary_lender) || is_null($application->bid->alternative_lender),
            new RuntimeException("BID does not exist for application {$application->id}"),
        );

        $owner = $application->loan_writer;
        $brokerId = (int) $application->owner->mycrm_id;
        $creditLicense = $this->mycrm->onBehalfOfUser($brokerId)->brokers()->license($brokerId);

        $bidFilename = $application->bid->bid_filename;
        $bidLender = $application->bid->primary_lender;
        $alternativeBidLender = $application->bid->alternative_lender;

        $clientName = $application
            ->people()
            ->has('parentParts')
            ->get()
            ->filter(fn (Person $person) => ! $person->isNonBorrower())
            ->map(fn (Person $person) => $person->first_name)
            ->join(' and ');

        throw_unless(
            filled($creditLicense->name) &&
            filled($creditLicense->address) &&
            filled($creditLicense->businessNumber) &&
            filled($creditLicense->email) &&
            filled($creditLicense->creditLicenseNumber),
            new RuntimeException('Credit License data is incomplete')
        );

        return new BestInterestDutyDocument(
            bidFilename: $bidFilename,
            yourBroker: new YourBroker(
                clientName: $clientName,
                brokerName: $owner->name,
                brokerMobile: $owner->phone ?: 'N/A'
            ),
            fullTransparencyPartOne: new FullTransparencyPartOne(
                originationFee: (float) $bidLender->origination_fee,
                businessName: $creditLicense->name,
            ),
            broker: new Broker(
                account: new Account(
                    name: $owner->name,
                    partnerName: $application->group->name,
                    fullAddress: filled($application->group) && $application->group->full_address !== ''
                        ? $application->group->full_address
                        : 'N/A',
                    creditAuthDetails: $creditLicense->formatDetails(),
                    abn: $application->group->abn ?: 'N/A',
                ),
                creditType: '',
                legalEntityName: $application->group->legal_name ?: $application->group->name,
                brandingColour: $application->group?->settings->theme->primaryColour ?: config('tenants.app.bid.primary_color'),
                documentName: config('tenants.app.bid.document_name') ?? null,
                logoUrl: $this->applicationLogoUrl($application) ?: config('tenants.app.bid.logo_url'),
                licensee: new Licensee(
                    name: $creditLicense->name,
                    fullAddress: $creditLicense->address,
                    abn: $creditLicense->businessNumber,
                    email: $creditLicense->email,
                    number: $creditLicense->formatLicenseeDetails(),
                )
            ),
            primaryProduct: new SelectedProduct(
                lenderName: $bidLender->lender_name,
                lenderClass: $bidLender->lender_logo_class,
                loanTerm: $bidLender->formattedLoanTerm(),
                estimatedInterestRate: ($bidLender->customer_rate ?: '0.00').'%',
                requiredLoanAmount: Money::make($bidLender->required_loan_amount)->toDollars(),
                estimatedRepayment: $this->estimatedRepayment($bidLender),
                monthlyRepayment: Money::make($bidLender->monthly_payment)->toDollars()
            ),
            alternativeProduct: new SelectedProduct(
                lenderName: $alternativeBidLender->lender_name,
                lenderClass: $alternativeBidLender->lender_logo_class,
                loanTerm: $alternativeBidLender->formattedLoanTerm(),
                estimatedInterestRate: ($alternativeBidLender->customer_rate ?: '0.00').'%',
                requiredLoanAmount: Money::make($alternativeBidLender->required_loan_amount)->toDollars(),
                estimatedRepayment: $this->estimatedRepayment($alternativeBidLender),
                monthlyRepayment: Money::make($alternativeBidLender->monthly_payment)->toDollars(),
                alternativeSummary: $application->bid->alternative_summary,
            )
        );
    }

    private function estimatedRepayment(BidLender $bidLender): string
    {
        $frequency = Frequency::tryFrom($bidLender->payment_frequency) ?: Frequency::monthly();

        return sprintf(
            '%s per %s',
            Money::make($bidLender->regular_repayment)->toDollars(),
            Str::lower($frequency->suffixSingular()),
        );
    }
}
