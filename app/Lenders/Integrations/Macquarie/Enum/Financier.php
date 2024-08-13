<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\FinancialInstitution as NodifiFinancialInstitution;
use Spatie\Enum\Enum as BaseEnum;

/**
 * @method static self amex()
 * @method static self amp()
 * @method static self anz()
 * @method static self bankofsa()
 * @method static self bankofwa()
 * @method static self bendigo()
 * @method static self beyond()
 * @method static self bmwfin()
 * @method static self bankofqld()
 * @method static self capitalfin()
 * @method static self cashconv()
 * @method static self cba()
 * @method static self citibank()
 * @method static self commfirst()
 * @method static self credcorp()
 * @method static self cua()
 * @method static self defbank()
 * @method static self dolldirect()
 * @method static self fairgo()
 * @method static self flex()
 * @method static self capfin()
 * @method static self gefin()
 * @method static self genworth()
 * @method static self gbsnsw()
 * @method static self heritage()
 * @method static self holdenfin()
 * @method static self hondafin()
 * @method static self hsbc()
 * @method static self imblending()
 * @method static self ing()
 * @method static self keystart()
 * @method static self kwikfin()
 * @method static self latitude()
 * @method static self libertyfin()
 * @method static self lombardfin()
 * @method static self mqg()
 * @method static self mcbfin()
 * @method static self mebank()
 * @method static self mecultd()
 * @method static self mequity()
 * @method static self mercbenz()
 * @method static self money3()
 * @method static self moneyme()
 * @method static self nab()
 * @method static self npbs()
 * @method static self nissanfin()
 * @method static self oncecr()
 * @method static self pepperfin()
 * @method static self qbelend()
 * @method static self racvfin()
 * @method static self ramsdirect()
 * @method static self safrock()
 * @method static self stgbank()
 * @method static self suncorp()
 * @method static self tmbank()
 * @method static self thinksmart()
 * @method static self thornau()
 * @method static self toyotafin()
 * @method static self virginmob()
 * @method static self vodadp()
 * @method static self vwfin()
 * @method static self walker()
 * @method static self wbc()
 * @method static self wingate()
 * @method static self yamaha()
 * @method static self zipmoney()
 * @method static self other()
 * @method static bool isAmex(int|string $value = null)
 * @method static bool isAmp(int|string $value = null)
 * @method static bool isAnz(int|string $value = null)
 * @method static bool isBankofsa(int|string $value = null)
 * @method static bool isBankofwa(int|string $value = null)
 * @method static bool isBendigo(int|string $value = null)
 * @method static bool isBeyond(int|string $value = null)
 * @method static bool isBmwfin(int|string $value = null)
 * @method static bool isBankofqld(int|string $value = null)
 * @method static bool isCapitalfin(int|string $value = null)
 * @method static bool isCashconv(int|string $value = null)
 * @method static bool isCba(int|string $value = null)
 * @method static bool isCitibank(int|string $value = null)
 * @method static bool isCommfirst(int|string $value = null)
 * @method static bool isCredcorp(int|string $value = null)
 * @method static bool isCua(int|string $value = null)
 * @method static bool isDefbank(int|string $value = null)
 * @method static bool isDolldirect(int|string $value = null)
 * @method static bool isFairgo(int|string $value = null)
 * @method static bool isFlex(int|string $value = null)
 * @method static bool isCapfin(int|string $value = null)
 * @method static bool isGefin(int|string $value = null)
 * @method static bool isGenworth(int|string $value = null)
 * @method static bool isGbsnsw(int|string $value = null)
 * @method static bool isHeritage(int|string $value = null)
 * @method static bool isHoldenfin(int|string $value = null)
 * @method static bool isHondafin(int|string $value = null)
 * @method static bool isHsbc(int|string $value = null)
 * @method static bool isImblending(int|string $value = null)
 * @method static bool isIng(int|string $value = null)
 * @method static bool isKeystart(int|string $value = null)
 * @method static bool isKwikfin(int|string $value = null)
 * @method static bool isLatitude(int|string $value = null)
 * @method static bool isLibertyfin(int|string $value = null)
 * @method static bool isLombardfin(int|string $value = null)
 * @method static bool isMqg(int|string $value = null)
 * @method static bool isMcbfin(int|string $value = null)
 * @method static bool isMebank(int|string $value = null)
 * @method static bool isMecultd(int|string $value = null)
 * @method static bool isMequity(int|string $value = null)
 * @method static bool isMercbenz(int|string $value = null)
 * @method static bool isMoney3(int|string $value = null)
 * @method static bool isMoneyme(int|string $value = null)
 * @method static bool isNab(int|string $value = null)
 * @method static bool isNpbs(int|string $value = null)
 * @method static bool isNissanfin(int|string $value = null)
 * @method static bool isOncecr(int|string $value = null)
 * @method static bool isPepperfin(int|string $value = null)
 * @method static bool isQbelend(int|string $value = null)
 * @method static bool isRacvfin(int|string $value = null)
 * @method static bool isRamsdirect(int|string $value = null)
 * @method static bool isSafrock(int|string $value = null)
 * @method static bool isStgbank(int|string $value = null)
 * @method static bool isSuncorp(int|string $value = null)
 * @method static bool isTmbank(int|string $value = null)
 * @method static bool isThinksmart(int|string $value = null)
 * @method static bool isThornau(int|string $value = null)
 * @method static bool isToyotafin(int|string $value = null)
 * @method static bool isVirginmob(int|string $value = null)
 * @method static bool isVodadp(int|string $value = null)
 * @method static bool isVwfin(int|string $value = null)
 * @method static bool isWalker(int|string $value = null)
 * @method static bool isWbc(int|string $value = null)
 * @method static bool isWingate(int|string $value = null)
 * @method static bool isYamaha(int|string $value = null)
 * @method static bool isZipmoney(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 */
class Financier extends BaseEnum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            NodifiFinancialInstitution::AMP()->value => static::amp()->value,
            NodifiFinancialInstitution::ANZ()->value => static::anz()->value,
            NodifiFinancialInstitution::bankOfSouthAustralia()->value => static::bankofsa()->value,
            NodifiFinancialInstitution::bankOfQueensland()->value => static::bankofqld()->value,
            NodifiFinancialInstitution::cashConverters()->value => static::cashconv()->value,
            NodifiFinancialInstitution::CBA()->value => static::cba()->value,
            NodifiFinancialInstitution::citibank()->value => static::citibank()->value,
            NodifiFinancialInstitution::heritage()->value => static::heritage()->value,
            NodifiFinancialInstitution::HSBC()->value => static::hsbc()->value,
            NodifiFinancialInstitution::ING()->value => static::ing()->value,
            NodifiFinancialInstitution::latitude()->value => static::latitude()->value,
            NodifiFinancialInstitution::liberty()->value => static::libertyfin()->value,
            NodifiFinancialInstitution::macquarie()->value => static::mqg()->value,
            NodifiFinancialInstitution::money3()->value => static::money3()->value,
            NodifiFinancialInstitution::NAB()->value => static::nab()->value,
            NodifiFinancialInstitution::other()->value => static::other()->value,
            NodifiFinancialInstitution::pepper()->value => static::pepperfin()->value,
            NodifiFinancialInstitution::RAMS()->value => static::ramsdirect()->value,
            NodifiFinancialInstitution::stGeorge()->value => static::stgbank()->value,
            NodifiFinancialInstitution::suncorpMetway()->value => static::suncorp()->value,
            NodifiFinancialInstitution::westpac()->value => static::wbc()->value,
            NodifiFinancialInstitution::adelaidebank()->value => static::other()->value,
            NodifiFinancialInstitution::afterpay()->value => static::other()->value,
            NodifiFinancialInstitution::AMS()->value => static::other()->value,
            NodifiFinancialInstitution::AXA()->value => static::other()->value,
            NodifiFinancialInstitution::bankOfMelbourne()->value => static::other()->value,
            NodifiFinancialInstitution::bankwest()->value => static::other()->value,
            NodifiFinancialInstitution::bluestone()->value => static::other()->value,
            NodifiFinancialInstitution::challengeBank()->value => static::other()->value,
            NodifiFinancialInstitution::finance1()->value => static::other()->value,
            NodifiFinancialInstitution::homeloansLtd()->value => static::other()->value,
            NodifiFinancialInstitution::homeside()->value => static::other()->value,
            NodifiFinancialInstitution::nonBankLender()->value => static::other()->value,
            NodifiFinancialInstitution::other()->value => static::other()->value,
            NodifiFinancialInstitution::privateSource()->value => static::other()->value,
            NodifiFinancialInstitution::resimac()->value => static::other()->value,
            NodifiFinancialInstitution::theRock()->value => static::other()->value,
        ];
    }

    protected static function values(): array
    {
        return [
            'amex' => 'AMEX',
            'amp' => 'AMP',
            'anz' => 'ANZ',
            'bankofsa' => 'BANKOFSA',
            'bankofwa' => 'BANKOFWA',
            'bendigo' => 'BENDIGO',
            'beyond' => 'BEYOND',
            'bmwfin' => 'BMWFIN',
            'bankofqld' => 'BANKOFQLD',
            'capitalfin' => 'CAPITALFIN',
            'cashconv' => 'CASHCONV',
            'cba' => 'CBA',
            'citibank' => 'CITIBANK',
            'commfirst' => 'COMMFIRST',
            'credcorp' => 'CREDCORP',
            'cua' => 'CUA',
            'defbank' => 'DEFBANK',
            'dolldirect' => 'DOLLDIRECT',
            'fairgo' => 'FAIRGO',
            'flex' => 'FLEX',
            'capfin' => 'CAPFIN',
            'gefin' => 'GEFIN',
            'genworth' => 'GENWORTH',
            'gbsnsw' => 'GBSNSW',
            'heritage' => 'HERITAGE',
            'holdenfin' => 'HOLDENFIN',
            'hondafin' => 'HONDAFIN',
            'hsbc' => 'HSBC',
            'imblending' => 'IMBLENDING',
            'ing' => 'ING',
            'keystart' => 'KEYSTART',
            'kwikfin' => 'KWIKFIN',
            'latitude' => 'LATITUDE',
            'libertyfin' => 'LIBERTYFIN',
            'lombardfin' => 'LOMBARDFIN',
            'mqg' => 'MQG',
            'mcbfin' => 'MCBFIN',
            'mebank' => 'MEBANK',
            'mecultd' => 'MECULTD',
            'mequity' => 'MEQUITY',
            'mercbenz' => 'MERCBENZ',
            'money3' => 'MONEY3',
            'moneyme' => 'MONEYME',
            'nab' => 'NAB',
            'npbs' => 'NPBS',
            'nissanfin' => 'NISSANFIN',
            'oncecr' => 'ONCECR',
            'pepperfin' => 'PEPPERFIN',
            'qbelend' => 'QBELEND',
            'racvfin' => 'RACVFIN',
            'ramsdirect' => 'RAMSDIRECT',
            'safrock' => 'SAFROCK',
            'stgbank' => 'STGBANK',
            'suncorp' => 'SUNCORP',
            'tmbank' => 'TMBANK',
            'thinksmart' => 'THINKSMART',
            'thornau' => 'THORNAU',
            'toyotafin' => 'TOYOTAFIN',
            'virginmob' => 'VIRGINMOB',
            'vodadp' => 'VODADP',
            'vwfin' => 'VWFIN',
            'walker' => 'WALKER',
            'wbc' => 'WBC',
            'wingate' => 'WINGATE',
            'yamaha' => 'YAMAHA',
            'zipmoney' => 'ZIPMONEY',
            'other' => 'OTHER',
        ];
    }

    public function nodifiEnum(): string
    {
        return NodifiFinancialInstitution::class;
    }
}
