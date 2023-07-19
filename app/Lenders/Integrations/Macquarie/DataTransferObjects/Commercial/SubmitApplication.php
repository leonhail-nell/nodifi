<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial;

use App\Http\Helpers\DataHelpers;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Asset;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\CommentTexts;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\Applicant\Base\Company;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\Applicant\Base\CompanyTrustee;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\Applicant\Base\IndividualTrustee;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\Applicant\Base\Partner;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Quotation;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Response\Quote;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\SubmitApplication as BaseSubmitApplication;
use App\Lenders\Integrations\Macquarie\Enum\FinanceType;
use App\Lenders\Integrations\Macquarie\Enum\YesNo;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationType;

final class SubmitApplication extends BaseSubmitApplication
{
    // /** @var \App\Lenders\Integrations\Macquarie\DataTransferObjects\Base\Company[]|\App\Lenders\Integrations\Macquarie\DataTransferObjects\Base\CompanyTruestee[]|\App\Lenders\Integrations\Macquarie\DataTransferObjects\Base\IndividualTrustee[]|\App\Lenders\Integrations\Macquarie\DataTransferObjects\Base\Partner[] */
    public array $applicants;

    public YesNo $decisionDisclosure;

    public StreamlineProcessing $streamlineProcessing;

    public static function fromApplicationQuote(Application $application, Quote $quote): self
    {

        $purchase = $application->purchases->first();

        return new self([
            'privacyDisclosure' => YesNo::yes(),
            'assetSubtype' => $purchase->lender->macquarie->assetSubtype,
            'financeType' => FinanceType::chattelMortgage(),
            'foreseeableChanges' => $application->getPrimaryPerson()->lender->macquarie->otherHasCircumstancesChanging,
            'applicants' => [
                self::mapApplicants($application),
            ],
            'assets' => [
                Asset::fromPurchase($purchase),
            ],
            'quotation' => Quotation::fromLoanQuote($application->loan, $quote),
            'commentTexts' => [
                CommentTexts::fromLoan($application->loan),
            ],
            'decisionDisclosure' => YesNo::yes(),
            'streamlineProcessing' => StreamlineProcessing::fromBusiness($application->primaryBusiness()),
        ]);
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

    private static function mapApplicants(Application $application): array
    {
        return match (ApplicationType::tryFrom($application->calculation->application_type)->value) {
            ApplicationType::commercialCompany()->value => Company::fromBusiness($application->primaryBusiness())->toArray(),
            ApplicationType::commercialTrustCompanyTrustee()->value => CompanyTrustee::fromBusiness($application->primaryBusiness())->toArray(),
            ApplicationType::commercialTrustIndividualTrustee()->value => IndividualTrustee::fromBusiness($application->primaryBusiness())->toArray(),
            ApplicationType::commercialPartnership()->value => Partner::fromBusiness($application->primaryBusiness())->toArray(),
            default => ['not found' => 'yes'],
        };
    }
}
