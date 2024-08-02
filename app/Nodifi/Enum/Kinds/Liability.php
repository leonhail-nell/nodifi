<?php

namespace App\Nodifi\Enum\Kinds;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

/**
 * @method static self liability()
 * @method static self cardsCredit()
 * @method static self creditCard()
 * @method static self fuelCard()
 * @method static self lineOfCreditUnsecured()
 * @method static self overdraft()
 * @method static self storeCard()
 * @method static self loanAsset()
 * @method static self carLoan()
 * @method static self novatedLease()
 * @method static self otherAssetLoan()
 * @method static self loanOther()
 * @method static self interestFreeNonCard()
 * @method static self loanAsGuarantor()
 * @method static self otherLoan()
 * @method static self payDayLoan()
 * @method static self unsecuredPersonalLoan()
 * @method static self loanRealEstate()
 * @method static self lineOfCreditSecured()
 * @method static self mortgageInvestment()
 * @method static self mortgageOwnerOccupied()
 * @method static self otherLiability()
 * @method static self HECSHELP()
 * @method static self otherLiability()
 * @method static self outstandingTaxation()
 * @method static self buyNowPayLater()
 * @method static bool isLiability(int|string $value = null)
 * @method static bool isCardsCredit(int|string $value = null)
 * @method static bool isCreditCard(int|string $value = null)
 * @method static bool isFuelCard(int|string $value = null)
 * @method static bool isLineOfCreditUnsecured(int|string $value = null)
 * @method static bool isOverdraft(int|string $value = null)
 * @method static bool isStoreCard(int|string $value = null)
 * @method static bool isLoanAsset(int|string $value = null)
 * @method static bool isCarLoan(int|string $value = null)
 * @method static bool isNovatedLease(int|string $value = null)
 * @method static bool isOtherAssetLoan(int|string $value = null)
 * @method static bool isLoanOther(int|string $value = null)
 * @method static bool isInterestFree(int|string $value = nullnon-card)()
 * @method static bool isLoanAsGuarantor(int|string $value = null)
 * @method static bool isOtherLoan(int|string $value = null)
 * @method static bool isPayDayLoan(int|string $value = null)
 * @method static bool isUnsecuredPersonal Loan(int|string $value = null)
 * @method static bool isLoanRealEstate(int|string $value = null)
 * @method static bool isLineOfCreditSecured(int|string $value = null)
 * @method static bool isMortgageInvestment(int|string $value = null)
 * @method static bool isMortgageOwnerOccupied(int|string $value = null)
 * @method static bool isOtherLiability(int|string $value = null)
 * @method static bool isHECSHELP(int|string $value = null)
 * @method static bool isOtherLiability(int|string $value = null)
 * @method static bool isOutstandingTaxation(int|string $value = null)
 * @method static bool isBuyNowPayLater(int|string $value = null)
 */
#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
class Liability extends Kind
{
    //
}
