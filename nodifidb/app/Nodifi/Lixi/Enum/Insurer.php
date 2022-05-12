<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self aAMI()
 * @method static self aIAAustralia()
 * @method static self allianzAustralia()
 * @method static self aMPLimited()
 * @method static self aPI()
 * @method static self aPIA()
 * @method static self asteronLife(Suncorp)()
 * @method static self atradius()
 * @method static self australianPensionersInsurance()
 * @method static self australianUnity()
 * @method static self autoandGeneralInsurance()
 * @method static self aXAAustralia()
 * @method static self bingle()
 * @method static self bUPAAustralia()
 * @method static self buzz()
 * @method static self callidenInsurance()
 * @method static self cGUInsurance()
 * @method static self cHU()
 * @method static self chubb()
 * @method static self cIC()
 * @method static self cIL()
 * @method static self colonial()
 * @method static self commInsure()
 * @method static self commonwealthBank()
 * @method static self defenceServicesHomes()
 * @method static self elders()
 * @method static self esanda()
 * @method static self fAI()
 * @method static self fortis()
 * @method static self genworthFinancial()
 * @method static self gIO()
 * @method static self guardianInsurance()
 * @method static self guild()
 * @method static self hBF()
 * @method static self iNG()
 * @method static self insuranceAustraliaGroup()
 * @method static self insureMyRide()
 * @method static self justCar()
 * @method static self lFIGroupPtyLtd()
 * @method static self lifebroker()
 * @method static self macquarieLife()
 * @method static self manchesterUnityAustralia()
 * @method static self medibankPrivate()
 * @method static self mercantileMutual()
 * @method static self mLC()
 * @method static self mMI()
 * @method static self mutualCommunity()
 * @method static self nCUIS()
 * @method static self nIBHealthFunds()
 * @method static self nRMAInsurance()
 * @method static self nZI()
 * @method static self onePath(ANZ)()
 * @method static self other()
 * @method static self qReportJewelleryInsurance()
 * @method static self qBE()
 * @method static self qBEInsurance-MemberCare()
 * @method static self rAC()
 * @method static self rACWA()
 * @method static self rACQInsurance()
 * @method static self rACV()
 * @method static self realInsurance()
 * @method static self redwoodAdvisory()
 * @method static self sGIC()
 * @method static self sGIO()
 * @method static self shannons()
 * @method static self smartBusinessInsurancePtyLtd.()
 * @method static self sunAlliance()
 * @method static self suncorp()
 * @method static self superCheapAutoGroup()
 * @method static self superannuationWarehouse()
 * @method static self swann()
 * @method static self tAL(TowerAustralia)()
 * @method static self terriScheer()
 * @method static self tIO()
 * @method static self tradeCover()
 * @method static self vACC()
 * @method static self vero()
 * @method static self westernQBE()
 * @method static self westfarmers()
 * @method static self westpacInsuranceServices()
 * @method static self worldMarineandGeneral()
 * @method static self youInsured()
 *
 * @method static self zurichAustralia()
 * @method static self isAAMI(int|string $value = null)
 * @method static self isAIAAustralia(int|string $value = null)
 * @method static self isAllianzAustralia(int|string $value = null)
 * @method static self isAMPLimited(int|string $value = null)
 * @method static self isAPI(int|string $value = null)
 * @method static self isAPIA(int|string $value = null)
 * @method static self isAsteronLife(int|string $value = nullSuncorp)()
 * @method static self isAtradius(int|string $value = null)
 * @method static self isAustralianPensionersInsurance(int|string $value = null)
 * @method static self isAustralianUnity(int|string $value = null)
 * @method static self isAutoandGeneralInsurance(int|string $value = null)
 * @method static self isAXAAustralia(int|string $value = null)
 * @method static self isBingle(int|string $value = null)
 * @method static self isBUPAAustralia(int|string $value = null)
 * @method static self isBuzz(int|string $value = null)
 * @method static self isCallidenInsurance(int|string $value = null)
 * @method static self isCGUInsurance(int|string $value = null)
 * @method static self isCHU(int|string $value = null)
 * @method static self isChubb(int|string $value = null)
 * @method static self isCIC(int|string $value = null)
 * @method static self isCIL(int|string $value = null)
 * @method static self isColonial(int|string $value = null)
 * @method static self isCommInsure(int|string $value = null)
 * @method static self isCommonwealthBank(int|string $value = null)
 * @method static self isDefenceServicesHomes(int|string $value = null)
 * @method static self isElders(int|string $value = null)
 * @method static self isEsanda(int|string $value = null)
 * @method static self isFAI(int|string $value = null)
 * @method static self isFortis(int|string $value = null)
 * @method static self isGenworthFinancial(int|string $value = null)
 * @method static self isGIO(int|string $value = null)
 * @method static self isGuardianInsurance(int|string $value = null)
 * @method static self isGuild(int|string $value = null)
 * @method static self isHBF(int|string $value = null)
 * @method static self isING(int|string $value = null)
 * @method static self isInsuranceAustraliaGroup(int|string $value = null)
 * @method static self isInsureMyRide(int|string $value = null)
 * @method static self isJustCar(int|string $value = null)
 * @method static self isLFIGroupPtyLtd(int|string $value = null)
 * @method static self isLifebroker(int|string $value = null)
 * @method static self isMacquarieLife(int|string $value = null)
 * @method static self isManchesterUnityAustralia(int|string $value = null)
 * @method static self isMedibankPrivate(int|string $value = null)
 * @method static self isMercantileMutual(int|string $value = null)
 * @method static self isMLC(int|string $value = null)
 * @method static self isMMI(int|string $value = null)
 * @method static self isMutualCommunity(int|string $value = null)
 * @method static self isNCUIS(int|string $value = null)
 * @method static self isNIBHealthFunds(int|string $value = null)
 * @method static self isNRMAInsurance(int|string $value = null)
 * @method static self isNZI(int|string $value = null)
 * @method static self isOnePath(int|string $value = nullANZ)()
 * @method static self isOther(int|string $value = null)
 * @method static self isQReportJewelleryInsurance(int|string $value = null)
 * @method static self isQBE(int|string $value = null)
 * @method static self isQBEInsurance-MemberCare(int|string $value = null)
 * @method static self isRAC(int|string $value = null)
 * @method static self isRACWA(int|string $value = null)
 * @method static self isRACQInsurance(int|string $value = null)
 * @method static self isRACV(int|string $value = null)
 * @method static self isRealInsurance(int|string $value = null)
 * @method static self isRedwoodAdvisory(int|string $value = null)
 * @method static self isSGIC(int|string $value = null)
 * @method static self isSGIO(int|string $value = null)
 * @method static self isShannons(int|string $value = null)
 * @method static self isSmartBusinessInsurancePtyLtd.(int|string $value = null)
 * @method static self isSunAlliance(int|string $value = null)
 * @method static self isSuncorp(int|string $value = null)
 * @method static self isSuperCheapAutoGroup(int|string $value = null)
 * @method static self isSuperannuationWarehouse(int|string $value = null)
 * @method static self isSwann(int|string $value = null)
 * @method static self isTAL(int|string $value = nullTowerAustralia)()
 * @method static self isTerriScheer(int|string $value = null)
 * @method static self isTIO(int|string $value = null)
 * @method static self isTradeCover(int|string $value = null)
 * @method static self isVACC(int|string $value = null)
 * @method static self isVero(int|string $value = null)
 * @method static self isWesternQBE(int|string $value = null)
 * @method static self isWestfarmers(int|string $value = null)
 * @method static self isWestpacInsuranceServices(int|string $value = null)
 * @method static self isWorldMarineandGeneral(int|string $value = null)
 * @method static self isYouInsured(int|string $value = null)
 * @method static self isZurichAustralia(int|string $value = null)
 */
class Insurer extends Enum
{
    protected static function values(): array
    {
        return [
            'aAMI' => 'AAMI',
            'aIAAustralia' => 'AIA Australia',
            'allianzAustralia' => 'Allianz Australia',
            'aMPLimited' => 'AMP Limited',
            'aPI' => 'API',
            'aPIA' => 'APIA',
            'asteronLife(Suncorp)' => 'Asteron Life (Suncorp)',
            'atradius' => 'Atradius',
            'australianPensionersInsurance' => 'Australian Pensioners Insurance',
            'australianUnity' => 'Australian Unity',
            'autoandGeneralInsurance' => 'Auto and General Insurance',
            'aXAAustralia' => 'AXA Australia',
            'bingle' => 'Bingle',
            'bUPAAustralia' => 'BUPA Australia',
            'buzz' => 'Buzz',
            'callidenInsurance' => 'Calliden Insurance',
            'cGUInsurance' => 'CGU Insurance',
            'cHU' => 'CHU',
            'chubb' => 'Chubb',
            'cIC' => 'CIC',
            'cIL' => 'CIL',
            'colonial' => 'Colonial',
            'commInsure' => 'CommInsure',
            'commonwealthBank' => 'Commonwealth Bank',
            'defenceServicesHomes' => 'Defence Services Homes',
            'elders' => 'Elders',
            'esanda' => 'Esanda',
            'fAI' => 'FAI',
            'fortis' => 'Fortis',
            'genworthFinancial' => 'Genworth Financial',
            'gIO' => 'GIO',
            'guardianInsurance' => 'Guardian Insurance',
            'guild' => 'Guild',
            'hBF' => 'HBF',
            'iNG' => 'ING',
            'insuranceAustraliaGroup' => 'Insurance Australia Group',
            'insureMyRide' => 'InsureMyRide',
            'justCar' => 'Just Car',
            'lFIGroupPtyLtd' => 'LFI Group Pty Ltd',
            'lifebroker' => 'Lifebroker',
            'macquarieLife' => 'Macquarie Life',
            'manchesterUnityAustralia' => 'Manchester Unity Australia',
            'medibankPrivate' => 'Medibank Private',
            'mercantileMutual' => 'Mercantile Mutual',
            'mLC' => 'MLC',
            'mMI' => 'MMI',
            'mutualCommunity' => 'Mutual Community',
            'nCUIS' => 'NCUIS',
            'nIBHealthFunds' => 'NIB Health Funds',
            'nRMAInsurance' => 'NRMA Insurance',
            'nZI' => 'NZI',
            'onePath(ANZ)' => 'OnePath (ANZ)',
            'other' => 'Other',
            'qReportJewelleryInsurance' => 'Q Report Jewellery Insurance',
            'qBE' => 'QBE',
            'qBEInsurance-MemberCare' => 'QBE Insurance - MemberCare',
            'rAC' => 'RAC',
            'rACWA' => 'RAC WA',
            'rACQInsurance' => 'RACQ Insurance',
            'rACV' => 'RACV',
            'realInsurance' => 'Real Insurance',
            'redwoodAdvisory' => 'Redwood Advisory',
            'sGIC' => 'SGIC',
            'sGIO' => 'SGIO',
            'shannons' => 'Shannons',
            'smartBusinessInsurancePtyLtd.' => 'Smart Business Insurance Pty Ltd.',
            'sunAlliance' => 'Sun Alliance',
            'suncorp' => 'Suncorp',
            'superCheapAutoGroup' => 'Super Cheap Auto Group',
            'superannuationWarehouse' => 'Superannuation Warehouse',
            'swann' => 'Swann',
            'tAL(TowerAustralia)' => 'TAL (Tower Australia)',
            'terriScheer' => 'Terri Scheer',
            'tIO' => 'TIO',
            'tradeCover' => 'TradeCover',
            'vACC' => 'VACC',
            'vero' => 'Vero',
            'westernQBE' => 'Western QBE',
            'westfarmers' => 'Westfarmers',
            'westpacInsuranceServices' => 'Westpac Insurance Services',
            'worldMarineandGeneral' => 'World Marine and General',
            'youInsured' => 'You.insured',
            'zurichAustralia' => 'Zurich Australia',
        ];
    }
}
