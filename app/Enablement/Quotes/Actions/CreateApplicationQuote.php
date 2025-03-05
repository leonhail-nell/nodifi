<?php

declare(strict_types=1);

namespace App\Enablement\Quotes\Actions;

use App\ApplicationForms\Data\Models\UpdateQuoteSettingData;
use App\Calculators\Actions\StoreCalculatorAction;
use App\Calculators\Enums\CalculatorType;
use App\Enablement\Quotes\Enums\ApplicationQuoteType;
use App\Enablement\Quotes\Exceptions\QuoteException;
use App\Enums\Applications\ProductType;
use App\Enums\QuoteType;
use App\Models\Application\Application;
use App\Models\Application\ApplicationQuote;
use App\Models\Application\QuoteSetting;
use App\Nodifi\Enum\Values\AppLoanType;
use Illuminate\Support\Facades\DB;
use RuntimeException;

final readonly class CreateApplicationQuote
{
    public function __construct(
        private StoreCalculatorAction $createCalculator,
    ) {}

    public function __invoke(Application $application, ApplicationQuoteType $type): ApplicationQuote
    {
        throw_if(
            is_null($application->owner_user_id),
            new RuntimeException('Cannot create quote for application as it is unowned.')
        );

        throw_if(
            $application->isClosed(),
            new RuntimeException('Cannot create quote for application as it is closed.')
        );

        return DB::transaction(fn () => match ($type) {
            ApplicationQuoteType::LoanCalculator => $this->createLoanCalculator($application),
            ApplicationQuoteType::LenderComparison => $this->createLenderComparison($application),
        });
    }

    private function createLenderComparison(Application $application): ApplicationQuote
    {
        throw_if(
            $application->appLoanType() === AppLoanType::personalLoan()->value,
            QuoteException::unableToCreateLenderComparisonForUnsecuredLoan()
        );

        $lenderComparison = QuoteSetting::forceCreate([
            'user_id' => $application->owner_user_id,
            'quote_type' => QuoteType::Application,
            'name' => 'Lender Comparison',
            'description' => '',
            ...UpdateQuoteSettingData::fromApplication($application)->toArray(),
        ]);

        return ApplicationQuote::forceCreate([
            'application_id' => $application->id,
            'lender_comparison_id' => $lenderComparison->id,
            'name' => '',
            'notes' => '',
        ]);
    }

    private function createLoanCalculator(Application $application): ApplicationQuote
    {
        $loanCalculator = $this->createCalculator->__invoke(
            type: CalculatorType::AmortisationCalculator,
            application: $application,
            input: [
                'type' => $this->defaultProductType($application)?->value ?: ProductType::ChattelMortgageSSA->value,
                'input' => null,
            ],
        );

        return ApplicationQuote::forceCreate([
            'application_id' => $application->id,
            'loan_calculator_id' => $loanCalculator->id,
            'name' => '',
            'notes' => '',
        ]);
    }

    private function defaultProductType(Application $application): ?ProductType
    {
        if (
            filled($application->loan?->product_type)
            && $application->loan->product_type->supportsStructuredPayments()
        ) {
            return $application->loan->product_type;
        }

        return ProductType::defaultForApplication($application);
    }
}
