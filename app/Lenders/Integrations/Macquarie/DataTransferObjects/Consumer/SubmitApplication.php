<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\DataTransferObjects\Consumer;

use App\Http\Helpers\DataHelpers;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Asset;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\CommentTexts;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Quotation;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Response\Quote;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\SubmitApplication as BaseSubmitApplication;
use App\Lenders\Integrations\Macquarie\Enum\FinanceType;
use App\Lenders\Integrations\Macquarie\Enum\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\ApplicationType;

final class SubmitApplication extends BaseSubmitApplication
{
    /** * @return \App\Lenders\Integrations\Macquarie\DataTransferObjects\Consumer\Applicant[] */
    public array $applicants;

    public FinancialStatementApplication $financialStatementApplication;

    public static function fromApplicationQuote(Application $application, Quote $quote): self
    {
        $primaryApplicant = $application->primaryApplicant();
        $purchase = $application->purchases->first();

        return new self([
            'privacyDisclosure' => YesNo::yes(),
            'assetSubtype' => $purchase->lender->macquarie->assetSubtype,
            'financeType' => FinanceType::consumerLoan(),
            'foreseeableChanges' => $primaryApplicant->lender->macquarie->otherHasCircumstancesChanging ?: YesNo::no(),
            'applicants' => self::mapApplicants($application),
            'assets' => [
                Asset::fromPurchase($purchase),
            ],
            'quotation' => Quotation::fromLoanQuote($application->loan, $quote),
            'financialStatementApplication' => FinancialStatementApplication::fromApplication($application),
            'commentTexts' => [
                CommentTexts::fromLoan($application->loan),
            ],
        ]);
    }

    /**
     * @return \App\Lenders\Integrations\Macquarie\DataTransferObjects\Consumer\Applicant[]
     */
    private static function mapApplicants(Application $application): array
    {
        return match (ApplicationType::tryFrom($application->calculation->application_type)->value) {
            ApplicationType::consumerIndividualNonBorrowingSpouse()->value => $application->people
                ->filter(fn ($person) => $person->isPrimaryApplicant() || $person->isNonBorrower())
                ->map(fn (Person $person) => Applicant::fromPerson($person))
                ->values()
                ->toArray(),
            ApplicationType::consumerJoint()->value => $application->people
                ->filter->isApplicant()
                ->map(fn (Person $person) => Applicant::fromPerson($person))
                ->values()
                ->toArray(),
            default => $application->people
                ->filter->isPrimaryApplicant()
                ->map(fn (Person $person) => Applicant::fromPerson($person))
                ->values()
                ->toArray(),
        };
    }

    public function toArray(): array
    {
        return DataHelpers::arrayKeysToCase(array_merge(array_of_strings(parent::toArray(), except: [
            'applicants',
            'financialStatementApplication',
            'assets',
            'quotation',
            'commentTexts',
        ])), 'snake');
    }
}
