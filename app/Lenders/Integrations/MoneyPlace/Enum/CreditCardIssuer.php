<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\FinancialInstitution as NodifiFinancialInstitution;
use Spatie\Enum\Enum;

/**
 * @method static self anz()
 * @method static self bankwest()
 * @method static self cba()
 * @method static self citigroup()
 * @method static self hsbc()
 * @method static self latitude()
 * @method static self nab()
 * @method static self stGeorge()
 * @method static self westpac()
 * @method static self amex()
 * @method static self other()
 * @method static bool isAnz(int|string $value = null)
 * @method static bool isBankwest(int|string $value = null)
 * @method static bool isCba(int|string $value = null)
 * @method static bool isCitigroup(int|string $value = null)
 * @method static bool isHsbc(int|string $value = null)
 * @method static bool isLatitude(int|string $value = null)
 * @method static bool isNab(int|string $value = null)
 * @method static bool isStGeorge(int|string $value = null)
 * @method static bool isWestpac(int|string $value = null)
 * @method static bool isAmex(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 */
class CreditCardIssuer extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            NodifiFinancialInstitution::ANZ()->value => static::anz()->value,
            NodifiFinancialInstitution::bankwest()->value => static::bankwest()->value,
            NodifiFinancialInstitution::CBA()->value => static::cba()->value,
            NodifiFinancialInstitution::citibank()->value => static::citigroup()->value,
            NodifiFinancialInstitution::HSBC()->value => static::hsbc()->value,

            NodifiFinancialInstitution::latitude()->value => static::latitude()->value,
            NodifiFinancialInstitution::NAB()->value => static::nab()->value,
            NodifiFinancialInstitution::stGeorge()->value => static::stGeorge()->value,
            NodifiFinancialInstitution::westpac()->value => static::westpac()->value,

            NodifiFinancialInstitution::adelaidebank()->value => static::other()->value,
            NodifiFinancialInstitution::afterpay()->value => static::other()->value,
            NodifiFinancialInstitution::AMP()->value => static::other()->value,
            NodifiFinancialInstitution::AMS()->value => static::other()->value,
            NodifiFinancialInstitution::AXA()->value => static::other()->value,
            NodifiFinancialInstitution::bankOfMelbourne()->value => static::other()->value,
            NodifiFinancialInstitution::bankOfQueensland()->value => static::other()->value,
            NodifiFinancialInstitution::bankOfSouthAustralia()->value => static::other()->value,
            NodifiFinancialInstitution::bluestone()->value => static::other()->value,
            NodifiFinancialInstitution::cashConverters()->value => static::other()->value,
            NodifiFinancialInstitution::challengeBank()->value => static::other()->value,
            NodifiFinancialInstitution::finance1()->value => static::other()->value,
            NodifiFinancialInstitution::heritage()->value => static::other()->value,
            NodifiFinancialInstitution::homeloansLtd()->value => static::other()->value,
            NodifiFinancialInstitution::homeside()->value => static::other()->value,
            NodifiFinancialInstitution::ING()->value => static::other()->value,
            NodifiFinancialInstitution::liberty()->value => static::other()->value,
            NodifiFinancialInstitution::macquarie()->value => static::other()->value,
            NodifiFinancialInstitution::money3()->value => static::other()->value,
            NodifiFinancialInstitution::nonBankLender()->value => static::other()->value,
            NodifiFinancialInstitution::other()->value => static::other()->value,
            NodifiFinancialInstitution::pepper()->value => static::other()->value,
            NodifiFinancialInstitution::privateSource()->value => static::other()->value,
            NodifiFinancialInstitution::RAMS()->value => static::other()->value,
            NodifiFinancialInstitution::resimac()->value => static::other()->value,
            NodifiFinancialInstitution::suncorpMetway()->value => static::other()->value,
            NodifiFinancialInstitution::theRock()->value => static::other()->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return NodifiFinancialInstitution::class;
    }

    /**
     * @return array<string, string>
     */
    protected static function values(): array
    {
        return [
            'anz' => 'anz',
            'bankwest' => 'bankwest',
            'cba' => 'cba',
            'citigroup' => 'citigroup',
            'hsbc' => 'hsbc',
            'latitude' => 'latitude',
            'nab' => 'nab',
            'stGeorge' => 'st. george',
            'westpac' => 'westpac',
            'amex' => 'amex',
            'other' => 'other',
        ];
    }
}
