<?php

namespace App\Nodifi\Enum\Values;

use App\Concerns\Enum\MakeWhenFilled;
use App\Enums\Concerns\TriesFromNull;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

/**
 * @method static self adelaidebank()
 * @method static self afterpay()
 * @method static self AMP()
 * @method static self AMS()
 * @method static self ANZ()
 * @method static self AXA()
 * @method static self bankOfMelbourne()
 * @method static self bankOfQueensland()
 * @method static self bankOfSouthAustralia()
 * @method static self bankwest()
 * @method static self bluestone()
 * @method static self cashConverters()
 * @method static self CBA()
 * @method static self challengeBank()
 * @method static self citibank()
 * @method static self finance1()
 * @method static self heritage()
 * @method static self homeloansLtd()
 * @method static self homeside()
 * @method static self HSBC()
 * @method static self ING()
 * @method static self latitude()
 * @method static self liberty()
 * @method static self macquarie()
 * @method static self money3()
 * @method static self NAB()
 * @method static self nonBankLender()
 * @method static self other()
 * @method static self pepper()
 * @method static self privateSource()
 * @method static self RAMS()
 * @method static self resimac()
 * @method static self stGeorge()
 * @method static self suncorpMetway()
 * @method static self theRock()
 * @method static self westpac()
 * @method static bool isAdelaidebank(int|string $value = null)
 * @method static bool isAfterpay(int|string $value = null)
 * @method static bool isAmp(int|string $value = null)
 * @method static bool isAms(int|string $value = null)
 * @method static bool isAnz(int|string $value = null)
 * @method static bool isAxa(int|string $value = null)
 * @method static bool isBankOfMelbourne(int|string $value = null)
 * @method static bool isBankOfQueensland(int|string $value = null)
 * @method static bool isBankOfSouthAustralia(int|string $value = null)
 * @method static bool isBankwest(int|string $value = null)
 * @method static bool isBluestone(int|string $value = null)
 * @method static bool isCashConverters(int|string $value = null)
 * @method static bool isCba(int|string $value = null)
 * @method static bool isChallengeBank(int|string $value = null)
 * @method static bool isCitibank(int|string $value = null)
 * @method static bool isFinance1(int|string $value = null)
 * @method static bool isHeritage(int|string $value = null)
 * @method static bool isHomeloansLtd(int|string $value = null)
 * @method static bool isHomeside(int|string $value = null)
 * @method static bool isHsbc(int|string $value = null)
 * @method static bool isIng(int|string $value = null)
 * @method static bool isLatitude(int|string $value = null)
 * @method static bool isLiberty(int|string $value = null)
 * @method static bool isMacquarie(int|string $value = null)
 * @method static bool isMoney3(int|string $value = null)
 * @method static bool isNab(int|string $value = null)
 * @method static bool isNonBankLender(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isPepper(int|string $value = null)
 * @method static bool isPrivateSource(int|string $value = null)
 * @method static bool isRams(int|string $value = null)
 * @method static bool isResimac(int|string $value = null)
 * @method static bool isStGeorge(int|string $value = null)
 * @method static bool isSuncorpMetway(int|string $value = null)
 * @method static bool isTheRock(int|string $value = null)
 * @method static bool isWestpac(int|string $value = null)
 */
#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
class FinancialInstitution extends Value
{
    use MakeWhenFilled, TriesFromNull;
}
