<?php

namespace App\Nodifi\Enum\Kinds;

use App\Nodifi\Enum\Values\ResidentialSituation;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use RuntimeException;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

/**
 * @method static self expense()
 * @method static self accommodationExpense()
 * @method static self boarder()
 * @method static self employerProvided()
 * @method static self livingWithParents()
 * @method static self mortgageOwnerOccupied()
 * @method static self ownOutright()
 * @method static self renterAgent()
 * @method static self renterPrivate()
 * @method static self cardCreditPayment()
 * @method static self creditCard()
 * @method static self fuelCard()
 * @method static self lineOfCreditUnsecured()
 * @method static self overdraft()
 * @method static self storeCard()
 * @method static self livingExpenses()
 * @method static self loanPaymentAssetFinance()
 * @method static self carLoan()
 * @method static self equipmentFinance()
 * @method static self novatedLease()
 * @method static self otherAssetLoan()
 * @method static self loanPaymentOther()
 * @method static self interestFreeFinance()
 * @method static self loanAsGuarantor()
 * @method static self otherLoan()
 * @method static self payDayLoan()
 * @method static self unsecuredPersonalLoan()
 * @method static self loanPaymentPropertyInvestment()
 * @method static self lineOfCreditSecured()
 * @method static self mortgageInvestment()
 * @method static self otherExpense()
 * @method static self HECSHelp()
 * @method static self otherExpense()
 * @method static self outstandingTaxation()
 * @method static self buyNowPayLater()
 * @method static bool isExpense(int|string $value = null)
 * @method static bool isAccommodationExpense(int|string $value = null)
 * @method static bool isBoarder(int|string $value = null)
 * @method static bool isEmployerProvided(int|string $value = null)
 * @method static bool isLivingWithParents(int|string $value = null)
 * @method static bool isMortgageOwnerOccupied(int|string $value = null)
 * @method static bool isOwnOutright(int|string $value = null)
 * @method static bool isRenterAgent(int|string $value = null)
 * @method static bool isRenterPrivate(int|string $value = null)
 * @method static bool isCardCreditPayment(int|string $value = null)
 * @method static bool isCreditCard(int|string $value = null)
 * @method static bool isFuelCard(int|string $value = null)
 * @method static bool isLineOfCreditUnsecured(int|string $value = null)
 * @method static bool isOverdraft(int|string $value = null)
 * @method static bool isStoreCard(int|string $value = null)
 * @method static bool isLivingExpenses(int|string $value = null)
 * @method static bool isLoanPaymentAssetFinance(int|string $value = null)
 * @method static bool isCarLoan(int|string $value = null)
 * @method static bool isEquipmentFinance(int|string $value = null)
 * @method static bool isNovatedLease(int|string $value = null)
 * @method static bool isOtherAssetLoan(int|string $value = null)
 * @method static bool isLoanPaymentOther(int|string $value = null)
 * @method static bool isInterestFreeFinance(int|string $value = null)
 * @method static bool isLoanAsGuarantor(int|string $value = null)
 * @method static bool isOtherLoan(int|string $value = null)
 * @method static bool isPayDayLoan(int|string $value = null)
 * @method static bool isUnsecuredPersonalLoan(int|string $value = null)
 * @method static bool isLoanPaymentPropertyInvestment(int|string $value = null)
 * @method static bool isLineOfCreditSecured(int|string $value = null)
 * @method static bool isMortgageInvestment(int|string $value = null)
 * @method static bool isOtherExpense(int|string $value = null)
 * @method static bool isHECSHelp(int|string $value = null)
 * @method static bool isOtherExpense(int|string $value = null)
 * @method static bool isBuyNowPayLater(int|string $value = null)
 */
#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
class Expense extends Kind
{
    public function toResidentialSituation(): ResidentialSituation
    {
        return match (true) {
            $this->isMortgageOwnerOccupied() => ResidentialSituation::mortgageOwnerOccupied(),
            $this->isOwnOutright() => ResidentialSituation::ownOutright(),
            $this->isEmployerProvided() => ResidentialSituation::employerProvided(),
            $this->isRenterAgent() => ResidentialSituation::renterAgent(),
            $this->isRenterPrivate() => ResidentialSituation::renterPrivate(),
            $this->isLivingWithParents() => ResidentialSituation::livingWithParents(),
            $this->isBoarder() => ResidentialSituation::boarder(),
            default => throw new RuntimeException(sprintf(
                'Unsupported mapping to residential situation from expense kind `%s`.',
                $this->value
            ))
        };
    }
}
