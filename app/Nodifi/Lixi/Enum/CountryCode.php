<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Enum\Values\Country;
use App\Nodifi\Lixi\Enum;
use Throwable;

/**
 * @method static self AD()
 * @method static self AE()
 * @method static self AF()
 * @method static self AG()
 * @method static self AI()
 * @method static self AL()
 * @method static self AM()
 * @method static self AO()
 * @method static self AQ()
 * @method static self AR()
 * @method static self AS()
 * @method static self AT()
 * @method static self AU()
 * @method static self AW()
 * @method static self AX()
 * @method static self AZ()
 * @method static self BA()
 * @method static self BB()
 * @method static self BD()
 * @method static self BE()
 * @method static self BF()
 * @method static self BG()
 * @method static self BH()
 * @method static self BI()
 * @method static self BJ()
 * @method static self BL()
 * @method static self BM()
 * @method static self BN()
 * @method static self BO()
 * @method static self BQ()
 * @method static self BR()
 * @method static self BS()
 * @method static self BT()
 * @method static self BV()
 * @method static self BW()
 * @method static self BY()
 * @method static self BZ()
 * @method static self CA()
 * @method static self CC()
 * @method static self CD()
 * @method static self CF()
 * @method static self CG()
 * @method static self CH()
 * @method static self CI()
 * @method static self CK()
 * @method static self CL()
 * @method static self CM()
 * @method static self CN()
 * @method static self CO()
 * @method static self CR()
 * @method static self CU()
 * @method static self CV()
 * @method static self CW()
 * @method static self CX()
 * @method static self CY()
 * @method static self CZ()
 * @method static self DE()
 * @method static self DJ()
 * @method static self DK()
 * @method static self DM()
 * @method static self DO()
 * @method static self DZ()
 * @method static self EC()
 * @method static self EE()
 * @method static self EG()
 * @method static self EH()
 * @method static self ER()
 * @method static self ES()
 * @method static self ET()
 * @method static self FI()
 * @method static self FJ()
 * @method static self FK()
 * @method static self FM()
 * @method static self FO()
 * @method static self FR()
 * @method static self GA()
 * @method static self GB()
 * @method static self GD()
 * @method static self GE()
 * @method static self GF()
 * @method static self GG()
 * @method static self GH()
 * @method static self GI()
 * @method static self GL()
 * @method static self GM()
 * @method static self GN()
 * @method static self GP()
 * @method static self GQ()
 * @method static self GR()
 * @method static self GS()
 * @method static self GT()
 * @method static self GU()
 * @method static self GW()
 * @method static self GY()
 * @method static self HK()
 * @method static self HM()
 * @method static self HN()
 * @method static self HR()
 * @method static self HT()
 * @method static self HU()
 * @method static self ID()
 * @method static self IE()
 * @method static self IL()
 * @method static self IM()
 * @method static self IN()
 * @method static self IO()
 * @method static self IQ()
 * @method static self IR()
 * @method static self IS()
 * @method static self IT()
 * @method static self JE()
 * @method static self JM()
 * @method static self JO()
 * @method static self JP()
 * @method static self KE()
 * @method static self KG()
 * @method static self KH()
 * @method static self KI()
 * @method static self KM()
 * @method static self KN()
 * @method static self KP()
 * @method static self KR()
 * @method static self KW()
 * @method static self KY()
 * @method static self KZ()
 * @method static self LA()
 * @method static self LB()
 * @method static self LC()
 * @method static self LI()
 * @method static self LK()
 * @method static self LR()
 * @method static self LS()
 * @method static self LT()
 * @method static self LU()
 * @method static self LV()
 * @method static self LY()
 * @method static self MA()
 * @method static self MC()
 * @method static self MD()
 * @method static self ME()
 * @method static self MF()
 * @method static self MG()
 * @method static self MH()
 * @method static self MK()
 * @method static self ML()
 * @method static self MM()
 * @method static self MN()
 * @method static self MO()
 * @method static self MP()
 * @method static self MQ()
 * @method static self MR()
 * @method static self MS()
 * @method static self MT()
 * @method static self MU()
 * @method static self MV()
 * @method static self MW()
 * @method static self MX()
 * @method static self MY()
 * @method static self MZ()
 * @method static self NA()
 * @method static self NC()
 * @method static self NE()
 * @method static self NF()
 * @method static self NG()
 * @method static self NI()
 * @method static self NL()
 * @method static self NO()
 * @method static self NP()
 * @method static self NR()
 * @method static self NU()
 * @method static self NZ()
 * @method static self OM()
 * @method static self PA()
 * @method static self PE()
 * @method static self PF()
 * @method static self PG()
 * @method static self PH()
 * @method static self PK()
 * @method static self PL()
 * @method static self PM()
 * @method static self PN()
 * @method static self PR()
 * @method static self PS()
 * @method static self PT()
 * @method static self PW()
 * @method static self PY()
 * @method static self QA()
 * @method static self RE()
 * @method static self RO()
 * @method static self RS()
 * @method static self RU()
 * @method static self RW()
 * @method static self SA()
 * @method static self SB()
 * @method static self SC()
 * @method static self SD()
 * @method static self SE()
 * @method static self SG()
 * @method static self SH()
 * @method static self SI()
 * @method static self SJ()
 * @method static self SK()
 * @method static self SL()
 * @method static self SM()
 * @method static self SN()
 * @method static self SO()
 * @method static self SR()
 * @method static self SS()
 * @method static self ST()
 * @method static self SV()
 * @method static self SX()
 * @method static self SY()
 * @method static self SZ()
 * @method static self TC()
 * @method static self TD()
 * @method static self TF()
 * @method static self TG()
 * @method static self TH()
 * @method static self TJ()
 * @method static self TK()
 * @method static self TL()
 * @method static self TM()
 * @method static self TN()
 * @method static self TO()
 * @method static self TR()
 * @method static self TT()
 * @method static self TV()
 * @method static self TW()
 * @method static self TZ()
 * @method static self UA()
 * @method static self UG()
 * @method static self UM()
 * @method static self US()
 * @method static self UY()
 * @method static self UZ()
 * @method static self VA()
 * @method static self VC()
 * @method static self VE()
 * @method static self VG()
 * @method static self VI()
 * @method static self VN()
 * @method static self VU()
 * @method static self WF()
 * @method static self WS()
 * @method static self XK()
 * @method static self YE()
 * @method static self YT()
 * @method static self ZA()
 * @method static self ZM()
 * @method static self ZW()
 * @method static bool isAD(int|string $value = null)
 * @method static bool isAE(int|string $value = null)
 * @method static bool isAF(int|string $value = null)
 * @method static bool isAG(int|string $value = null)
 * @method static bool isAI(int|string $value = null)
 * @method static bool isAL(int|string $value = null)
 * @method static bool isAM(int|string $value = null)
 * @method static bool isAO(int|string $value = null)
 * @method static bool isAQ(int|string $value = null)
 * @method static bool isAR(int|string $value = null)
 * @method static bool isAS(int|string $value = null)
 * @method static bool isAT(int|string $value = null)
 * @method static bool isAU(int|string $value = null)
 * @method static bool isAW(int|string $value = null)
 * @method static bool isAX(int|string $value = null)
 * @method static bool isAZ(int|string $value = null)
 * @method static bool isBA(int|string $value = null)
 * @method static bool isBB(int|string $value = null)
 * @method static bool isBD(int|string $value = null)
 * @method static bool isBE(int|string $value = null)
 * @method static bool isBF(int|string $value = null)
 * @method static bool isBG(int|string $value = null)
 * @method static bool isBH(int|string $value = null)
 * @method static bool isBI(int|string $value = null)
 * @method static bool isBJ(int|string $value = null)
 * @method static bool isBL(int|string $value = null)
 * @method static bool isBM(int|string $value = null)
 * @method static bool isBN(int|string $value = null)
 * @method static bool isBO(int|string $value = null)
 * @method static bool isBQ(int|string $value = null)
 * @method static bool isBR(int|string $value = null)
 * @method static bool isBS(int|string $value = null)
 * @method static bool isBT(int|string $value = null)
 * @method static bool isBV(int|string $value = null)
 * @method static bool isBW(int|string $value = null)
 * @method static bool isBY(int|string $value = null)
 * @method static bool isBZ(int|string $value = null)
 * @method static bool isCA(int|string $value = null)
 * @method static bool isCC(int|string $value = null)
 * @method static bool isCD(int|string $value = null)
 * @method static bool isCF(int|string $value = null)
 * @method static bool isCG(int|string $value = null)
 * @method static bool isCH(int|string $value = null)
 * @method static bool isCI(int|string $value = null)
 * @method static bool isCK(int|string $value = null)
 * @method static bool isCL(int|string $value = null)
 * @method static bool isCM(int|string $value = null)
 * @method static bool isCN(int|string $value = null)
 * @method static bool isCO(int|string $value = null)
 * @method static bool isCR(int|string $value = null)
 * @method static bool isCU(int|string $value = null)
 * @method static bool isCV(int|string $value = null)
 * @method static bool isCW(int|string $value = null)
 * @method static bool isCX(int|string $value = null)
 * @method static bool isCY(int|string $value = null)
 * @method static bool isCZ(int|string $value = null)
 * @method static bool isDE(int|string $value = null)
 * @method static bool isDJ(int|string $value = null)
 * @method static bool isDK(int|string $value = null)
 * @method static bool isDM(int|string $value = null)
 * @method static bool isDO(int|string $value = null)
 * @method static bool isDZ(int|string $value = null)
 * @method static bool isEC(int|string $value = null)
 * @method static bool isEE(int|string $value = null)
 * @method static bool isEG(int|string $value = null)
 * @method static bool isEH(int|string $value = null)
 * @method static bool isER(int|string $value = null)
 * @method static bool isES(int|string $value = null)
 * @method static bool isET(int|string $value = null)
 * @method static bool isFI(int|string $value = null)
 * @method static bool isFJ(int|string $value = null)
 * @method static bool isFK(int|string $value = null)
 * @method static bool isFM(int|string $value = null)
 * @method static bool isFO(int|string $value = null)
 * @method static bool isFR(int|string $value = null)
 * @method static bool isGA(int|string $value = null)
 * @method static bool isGB(int|string $value = null)
 * @method static bool isGD(int|string $value = null)
 * @method static bool isGE(int|string $value = null)
 * @method static bool isGF(int|string $value = null)
 * @method static bool isGG(int|string $value = null)
 * @method static bool isGH(int|string $value = null)
 * @method static bool isGI(int|string $value = null)
 * @method static bool isGL(int|string $value = null)
 * @method static bool isGM(int|string $value = null)
 * @method static bool isGN(int|string $value = null)
 * @method static bool isGP(int|string $value = null)
 * @method static bool isGQ(int|string $value = null)
 * @method static bool isGR(int|string $value = null)
 * @method static bool isGS(int|string $value = null)
 * @method static bool isGT(int|string $value = null)
 * @method static bool isGU(int|string $value = null)
 * @method static bool isGW(int|string $value = null)
 * @method static bool isGY(int|string $value = null)
 * @method static bool isHK(int|string $value = null)
 * @method static bool isHM(int|string $value = null)
 * @method static bool isHN(int|string $value = null)
 * @method static bool isHR(int|string $value = null)
 * @method static bool isHT(int|string $value = null)
 * @method static bool isHU(int|string $value = null)
 * @method static bool isID(int|string $value = null)
 * @method static bool isIE(int|string $value = null)
 * @method static bool isIL(int|string $value = null)
 * @method static bool isIM(int|string $value = null)
 * @method static bool isIN(int|string $value = null)
 * @method static bool isIO(int|string $value = null)
 * @method static bool isIQ(int|string $value = null)
 * @method static bool isIR(int|string $value = null)
 * @method static bool isIS(int|string $value = null)
 * @method static bool isIT(int|string $value = null)
 * @method static bool isJE(int|string $value = null)
 * @method static bool isJM(int|string $value = null)
 * @method static bool isJO(int|string $value = null)
 * @method static bool isJP(int|string $value = null)
 * @method static bool isKE(int|string $value = null)
 * @method static bool isKG(int|string $value = null)
 * @method static bool isKH(int|string $value = null)
 * @method static bool isKI(int|string $value = null)
 * @method static bool isKM(int|string $value = null)
 * @method static bool isKN(int|string $value = null)
 * @method static bool isKP(int|string $value = null)
 * @method static bool isKR(int|string $value = null)
 * @method static bool isKW(int|string $value = null)
 * @method static bool isKY(int|string $value = null)
 * @method static bool isKZ(int|string $value = null)
 * @method static bool isLA(int|string $value = null)
 * @method static bool isLB(int|string $value = null)
 * @method static bool isLC(int|string $value = null)
 * @method static bool isLI(int|string $value = null)
 * @method static bool isLK(int|string $value = null)
 * @method static bool isLR(int|string $value = null)
 * @method static bool isLS(int|string $value = null)
 * @method static bool isLT(int|string $value = null)
 * @method static bool isLU(int|string $value = null)
 * @method static bool isLV(int|string $value = null)
 * @method static bool isLY(int|string $value = null)
 * @method static bool isMA(int|string $value = null)
 * @method static bool isMC(int|string $value = null)
 * @method static bool isMD(int|string $value = null)
 * @method static bool isME(int|string $value = null)
 * @method static bool isMF(int|string $value = null)
 * @method static bool isMG(int|string $value = null)
 * @method static bool isMH(int|string $value = null)
 * @method static bool isMK(int|string $value = null)
 * @method static bool isML(int|string $value = null)
 * @method static bool isMM(int|string $value = null)
 * @method static bool isMN(int|string $value = null)
 * @method static bool isMO(int|string $value = null)
 * @method static bool isMP(int|string $value = null)
 * @method static bool isMQ(int|string $value = null)
 * @method static bool isMR(int|string $value = null)
 * @method static bool isMS(int|string $value = null)
 * @method static bool isMT(int|string $value = null)
 * @method static bool isMU(int|string $value = null)
 * @method static bool isMV(int|string $value = null)
 * @method static bool isMW(int|string $value = null)
 * @method static bool isMX(int|string $value = null)
 * @method static bool isMY(int|string $value = null)
 * @method static bool isMZ(int|string $value = null)
 * @method static bool isNA(int|string $value = null)
 * @method static bool isNC(int|string $value = null)
 * @method static bool isNE(int|string $value = null)
 * @method static bool isNF(int|string $value = null)
 * @method static bool isNG(int|string $value = null)
 * @method static bool isNI(int|string $value = null)
 * @method static bool isNL(int|string $value = null)
 * @method static bool isNO(int|string $value = null)
 * @method static bool isNP(int|string $value = null)
 * @method static bool isNR(int|string $value = null)
 * @method static bool isNU(int|string $value = null)
 * @method static bool isNZ(int|string $value = null)
 * @method static bool isOM(int|string $value = null)
 * @method static bool isPA(int|string $value = null)
 * @method static bool isPE(int|string $value = null)
 * @method static bool isPF(int|string $value = null)
 * @method static bool isPG(int|string $value = null)
 * @method static bool isPH(int|string $value = null)
 * @method static bool isPK(int|string $value = null)
 * @method static bool isPL(int|string $value = null)
 * @method static bool isPM(int|string $value = null)
 * @method static bool isPN(int|string $value = null)
 * @method static bool isPR(int|string $value = null)
 * @method static bool isPS(int|string $value = null)
 * @method static bool isPT(int|string $value = null)
 * @method static bool isPW(int|string $value = null)
 * @method static bool isPY(int|string $value = null)
 * @method static bool isQA(int|string $value = null)
 * @method static bool isRE(int|string $value = null)
 * @method static bool isRO(int|string $value = null)
 * @method static bool isRS(int|string $value = null)
 * @method static bool isRU(int|string $value = null)
 * @method static bool isRW(int|string $value = null)
 * @method static bool isSA(int|string $value = null)
 * @method static bool isSB(int|string $value = null)
 * @method static bool isSC(int|string $value = null)
 * @method static bool isSD(int|string $value = null)
 * @method static bool isSE(int|string $value = null)
 * @method static bool isSG(int|string $value = null)
 * @method static bool isSH(int|string $value = null)
 * @method static bool isSI(int|string $value = null)
 * @method static bool isSJ(int|string $value = null)
 * @method static bool isSK(int|string $value = null)
 * @method static bool isSL(int|string $value = null)
 * @method static bool isSM(int|string $value = null)
 * @method static bool isSN(int|string $value = null)
 * @method static bool isSO(int|string $value = null)
 * @method static bool isSR(int|string $value = null)
 * @method static bool isSS(int|string $value = null)
 * @method static bool isST(int|string $value = null)
 * @method static bool isSV(int|string $value = null)
 * @method static bool isSX(int|string $value = null)
 * @method static bool isSY(int|string $value = null)
 * @method static bool isSZ(int|string $value = null)
 * @method static bool isTC(int|string $value = null)
 * @method static bool isTD(int|string $value = null)
 * @method static bool isTF(int|string $value = null)
 * @method static bool isTG(int|string $value = null)
 * @method static bool isTH(int|string $value = null)
 * @method static bool isTJ(int|string $value = null)
 * @method static bool isTK(int|string $value = null)
 * @method static bool isTL(int|string $value = null)
 * @method static bool isTM(int|string $value = null)
 * @method static bool isTN(int|string $value = null)
 * @method static bool isTO(int|string $value = null)
 * @method static bool isTR(int|string $value = null)
 * @method static bool isTT(int|string $value = null)
 * @method static bool isTV(int|string $value = null)
 * @method static bool isTW(int|string $value = null)
 * @method static bool isTZ(int|string $value = null)
 * @method static bool isUA(int|string $value = null)
 * @method static bool isUG(int|string $value = null)
 * @method static bool isUM(int|string $value = null)
 * @method static bool isUS(int|string $value = null)
 * @method static bool isUY(int|string $value = null)
 * @method static bool isUZ(int|string $value = null)
 * @method static bool isVA(int|string $value = null)
 * @method static bool isVC(int|string $value = null)
 * @method static bool isVE(int|string $value = null)
 * @method static bool isVG(int|string $value = null)
 * @method static bool isVI(int|string $value = null)
 * @method static bool isVN(int|string $value = null)
 * @method static bool isVU(int|string $value = null)
 * @method static bool isWF(int|string $value = null)
 * @method static bool isWS(int|string $value = null)
 * @method static bool isXK(int|string $value = null)
 * @method static bool isYE(int|string $value = null)
 * @method static bool isYT(int|string $value = null)
 * @method static bool isZA(int|string $value = null)
 * @method static bool isZM(int|string $value = null)
 * @method static bool isZW(int|string $value = null)
 */
class CountryCode extends Enum
{
    public function toNodifi(): ?string
    {
        $mapped = [
            'AX' => 'Åland Islands',
            'BS' => 'Bahamas',
            'CV' => 'Cape Verde',
            'CC' => 'Cocos [Keeling] Islands',
            'CG' => 'Congo (Brazzaville)',
            'CD' => 'Congo (Kinshasa)',
            'CI' => "Cote d'Ivoire",
            'CZ' => 'Czech Republic',
            'GM' => 'Gambia, The',
            'GW' => 'Buinea-Bissau',
            'KP' => 'Korea, North',
            'KR' => 'Korea, South',
            'LA' => 'Laos',
            'MO' => 'Macau',
            'MM' => 'Myanmar [Burma]',
            'PS' => 'Palestinian Territories',
            'PN' => 'Pitcairn Islands',
            'RE' => 'Réunion',
            'RU' => 'Russia',
            'BL' => 'Saint Barthélemy',
            'SH' => 'Saint Helena',
            'MF' => 'Saint Martin',
            'ST' => 'São Tomé and Príncipe',
            'SS' => 'Sudan',
            'SY' => 'Syria',
            'TZ' => 'Tanzania',
            'TL' => 'Timor-Leste',
            'GB' => 'United Kingdom',
            'VN' => 'Vietnam',
        ][$this->label] ?? null;

        try {
            return Country::from($mapped ?: $this->value)->value;
        } catch (Throwable $e) {
            return Country::unknownOrInvalidRegion()->value;
        }
    }

    protected static function values(): array
    {
        return [
            'AF' => 'Afghanistan',
            'AX' => 'Aland Islands',
            'AL' => 'Albania',
            'DZ' => 'Algeria',
            'AS' => 'American Samoa',
            'AD' => 'Andorra',
            'AO' => 'Angola',
            'AI' => 'Anguilla',
            'AQ' => 'Antarctica',
            'AG' => 'Antigua and Barbuda',
            'AR' => 'Argentina',
            'AM' => 'Armenia',
            'AW' => 'Aruba',
            'AU' => 'Australia',
            'AT' => 'Austria',
            'AZ' => 'Azerbaijan',
            'BS' => 'Bahamas the',
            'BH' => 'Bahrain',
            'BD' => 'Bangladesh',
            'BB' => 'Barbados',
            'BY' => 'Belarus',
            'BE' => 'Belgium',
            'BZ' => 'Belize',
            'BJ' => 'Benin',
            'BM' => 'Bermuda',
            'BT' => 'Bhutan',
            'BO' => 'Bolivia',
            'BQ' => 'Bonaire Sint Eustatius and Saba',
            'BA' => 'Bosnia and Herzegovina',
            'BW' => 'Botswana',
            'BV' => 'Bouvet Island',
            'BR' => 'Brazil',
            'IO' => 'British Indian Ocean Territory',
            'BN' => 'Brunei Darussalam',
            'BG' => 'Bulgaria',
            'BF' => 'Burkina Faso',
            'BI' => 'Burundi',
            'CV' => 'Cabo Verde',
            'KH' => 'Cambodia',
            'CM' => 'Cameroon',
            'CA' => 'Canada',
            'KY' => 'Cayman Islands',
            'CF' => 'Central African Republic',
            'TD' => 'Chad',
            'CL' => 'Chile',
            'CN' => 'China',
            'CX' => 'Christmas Island',
            'CC' => 'Cocos Islands',
            'CO' => 'Colombia',
            'KM' => 'Comoros',
            'CG' => 'Congo the',
            'CD' => 'Congo the Democratic Republic of the',
            'CK' => 'Cook Islands',
            'CR' => 'Costa Rica',
            'CI' => 'Cote d Ivoire',
            'HR' => 'Croatia',
            'CU' => 'Cuba',
            'CW' => 'Curacao',
            'CY' => 'Cyprus',
            'CZ' => 'Czechia',
            'DK' => 'Denmark',
            'DJ' => 'Djibouti',
            'DM' => 'Dominica',
            'DO' => 'Dominican Republic',
            'EC' => 'Ecuador',
            'EG' => 'Egypt',
            'SV' => 'El Salvador',
            'GQ' => 'Equatorial Guinea',
            'ER' => 'Eritrea',
            'EE' => 'Estonia',
            'SZ' => 'Eswatini',
            'ET' => 'Ethiopia',
            'FK' => 'Falkland Islands',
            'FO' => 'Faroe Islands',
            'FJ' => 'Fiji',
            'FI' => 'Finland',
            'FR' => 'France',
            'GF' => 'French Guiana',
            'PF' => 'French Polynesia',
            'TF' => 'French Southern Territories',
            'GA' => 'Gabon',
            'GM' => 'Gambia',
            'GE' => 'Georgia',
            'DE' => 'Germany',
            'GH' => 'Ghana',
            'GI' => 'Gibraltar',
            'GR' => 'Greece',
            'GL' => 'Greenland',
            'GD' => 'Grenada',
            'GP' => 'Guadeloupe',
            'GU' => 'Guam',
            'GT' => 'Guatemala',
            'GG' => 'Guernsey',
            'GN' => 'Guinea',
            'GW' => 'Guinea Bissau',
            'GY' => 'Guyana',
            'HT' => 'Haiti',
            'HM' => 'Heard Island and McDonald Islands',
            'VA' => 'Holy See',
            'HN' => 'Honduras',
            'HK' => 'Hong Kong',
            'HU' => 'Hungary',
            'IS' => 'Iceland',
            'IN' => 'India',
            'ID' => 'Indonesia',
            'IR' => 'Iran',
            'IQ' => 'Iraq',
            'IE' => 'Ireland',
            'IM' => 'Isle of Man',
            'IL' => 'Israel',
            'IT' => 'Italy',
            'JM' => 'Jamaica',
            'JP' => 'Japan',
            'JE' => 'Jersey',
            'JO' => 'Jordan',
            'KZ' => 'Kazakhstan',
            'KE' => 'Kenya',
            'KI' => 'Kiribati',
            'KP' => 'Korea the Democratic People s Republic of',
            'KR' => 'Korea the Republic of',
            'KW' => 'Kuwait',
            'KG' => 'Kyrgyzstan',
            'LA' => 'Lao People s Democratic Republic',
            'LV' => 'Latvia',
            'LB' => 'Lebanon',
            'LS' => 'Lesotho',
            'LR' => 'Liberia',
            'LY' => 'Libya',
            'LI' => 'Liechtenstein',
            'LT' => 'Lithuania',
            'LU' => 'Luxembourg',
            'MO' => 'Macao',
            'MG' => 'Madagascar',
            'MW' => 'Malawi',
            'MY' => 'Malaysia',
            'MV' => 'Maldives',
            'ML' => 'Mali',
            'MT' => 'Malta',
            'MH' => 'Marshall Islands',
            'MQ' => 'Martinique',
            'MR' => 'Mauritania',
            'MU' => 'Mauritius',
            'YT' => 'Mayotte',
            'MX' => 'Mexico',
            'FM' => 'Micronesia',
            'MD' => 'Moldova',
            'MC' => 'Monaco',
            'MN' => 'Mongolia',
            'ME' => 'Montenegro',
            'MS' => 'Montserrat',
            'MA' => 'Morocco',
            'MZ' => 'Mozambique',
            'MM' => 'Myanmar',
            'NA' => 'Namibia',
            'NR' => 'Nauru',
            'NP' => 'Nepal',
            'NL' => 'Netherlands',
            'NC' => 'New Caledonia',
            'NZ' => 'New Zealand',
            'NI' => 'Nicaragua',
            'NE' => 'Niger',
            'NG' => 'Nigeria',
            'NU' => 'Niue',
            'NF' => 'Norfolk Island',
            'MP' => 'Northern Mariana Islands',
            'NO' => 'Norway',
            'OM' => 'Oman',
            'PK' => 'Pakistan',
            'PW' => 'Palau',
            'PS' => 'Palestine State of',
            'PA' => 'Panama',
            'PG' => 'Papua New Guinea',
            'PY' => 'Paraguay',
            'PE' => 'Peru',
            'PH' => 'Philippines',
            'PN' => 'Pitcairn',
            'PL' => 'Poland',
            'PT' => 'Portugal',
            'PR' => 'Puerto Rico',
            'QA' => 'Qatar',
            'MK' => 'Republic of North Macedonia',
            'RE' => 'Reunion',
            'RO' => 'Romania',
            'RU' => 'Russian Federation',
            'RW' => 'Rwanda',
            'BL' => 'Saint Barthelemy',
            'SH' => 'Saint Helena Ascension and Tristan da Cunha',
            'KN' => 'Saint Kitts and Nevis',
            'LC' => 'Saint Lucia',
            'MF' => 'Saint Martin French part',
            'PM' => 'Saint Pierre and Miquelon',
            'VC' => 'Saint Vincent and the Grenadines',
            'WS' => 'Samoa',
            'SM' => 'San Marino',
            'ST' => 'Sao Tome and Principe',
            'SA' => 'Saudi Arabia',
            'SN' => 'Senegal',
            'RS' => 'Serbia',
            'SC' => 'Seychelles',
            'SL' => 'Sierra Leone',
            'SG' => 'Singapore',
            'SX' => 'Sint Maarten Dutch part',
            'SK' => 'Slovakia',
            'SI' => 'Slovenia',
            'SB' => 'Solomon Islands',
            'SO' => 'Somalia',
            'ZA' => 'South Africa',
            'GS' => 'South Georgia and the South Sandwich Islands',
            'SS' => 'South Sudan',
            'ES' => 'Spain',
            'LK' => 'Sri Lanka',
            'SD' => 'Sudan',
            'SR' => 'Suriname',
            'SJ' => 'Svalbard and Jan Mayen',
            'SE' => 'Sweden',
            'CH' => 'Switzerland',
            'SY' => 'Syrian Arab Republic',
            'TW' => 'Taiwan',
            'TJ' => 'Tajikistan',
            'TZ' => 'Tanzania United Republic of',
            'TH' => 'Thailand',
            'TL' => 'Timor Leste',
            'TG' => 'Togo',
            'TK' => 'Tokelau',
            'TO' => 'Tonga',
            'TT' => 'Trinidad and Tobago',
            'TN' => 'Tunisia',
            'TR' => 'Turkey',
            'TM' => 'Turkmenistan',
            'TC' => 'Turks and Caicos Islands',
            'TV' => 'Tuvalu',
            'UG' => 'Uganda',
            'UA' => 'Ukraine',
            'AE' => 'United Arab Emirates',
            'GB' => 'United Kingdom of Great Britain and Northern Ireland',
            'UM' => 'United States Minor Outlying Islands',
            'US' => 'United States of America',
            'UY' => 'Uruguay',
            'UZ' => 'Uzbekistan',
            'VU' => 'Vanuatu',
            'VE' => 'Venezuela',
            'VN' => 'Viet Nam',
            'VG' => 'Virgin Islands British',
            'VI' => 'Virgin Islands U S',
            'WF' => 'Wallis and Futuna',
            'EH' => 'Western Sahara',
            'YE' => 'Yemen',
            'ZM' => 'Zambia',
            'ZW' => 'Zimbabwe',
        ];
    }
}
