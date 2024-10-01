<?php

namespace App\Enums;

use App\Models\Application\Lender;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use ArchTech\Enums\Options;
use RuntimeException;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum LenderSlug: string
{
    use Options;

    case AffordableCarLoans = 'affordable-car-loans';

    case AFS = 'afs';

    case AlexBank = 'alex-bank';

    case AMMF = 'ammf';

    case ANZ = 'anz';

    case Angle = 'angle';

    case Azora = 'azora';

    case Banjo = 'banjo';

    case BankOfMelbourne = 'bom';

    case BankOfQueensland = 'boq';

    case BankWest = 'bank-west';

    case BendigoBank = 'bendigo-bank';

    case Bizcap = 'bizcap';

    case Capital = 'capital';

    case CommonwealthBank = 'cba';

    case Dynamoney = 'dynamoney';

    case Earlypay = 'earlypay';

    case FinanceOne = 'finance-one';

    case FirstMac = 'first-mac';

    case FlexiCommercial = 'flexi';

    case GreenLightAuto = 'green-light-auto';

    case Ing = 'ing';

    case JudoBank = 'judo-bank';

    case Latitude = 'latitude';

    case Liberty = 'liberty';

    case Lumi = 'lumi';

    case Macquarie = 'macquarie';

    case Medfin = 'medfin';

    case Metro = 'metro';

    case Money3 = 'money-3';

    case MoneyPlace = 'money-place';

    case Morris = 'morris';

    case Moula = 'moula';

    case Multipli = 'multipli';

    case NAB = 'nab';

    case NowFinance = 'now-finance';

    case OnDeck = 'ondeck';

    case Other = 'other';

    case Pepper = 'pepper';

    case Plenti = 'plenti';

    case Prospa = 'prospa';

    case Resimac = 'resimac';

    case StGeorge = 'st-george';

    case Scotpac = 'scotpac';

    case SelfcoLeasing = 'selfco';

    case Shift = 'shift';

    case SocietyOne = 'society-one';

    case Suncorp = 'suncorp';

    case Westpac = 'westpac';

    case Wisr = 'wisr';

    case BigstoneCapital = 'bigstone-capital';

    case BrandedFinancialServices = 'branded-financial-services';

    case CNHIndustrialCapital = 'cnh-industrial-capital';

    case CommercialEquityGroup = 'commercial-equity-group';

    case DeLageLanden = 'de-lage-landen';

    case Finplant = 'finplant';

    case FleetPartners = 'fleet-partners';

    case GandG = 'g-and-g';

    case Interleasing = 'interleasing';

    case IronCapital = 'iron-capital';

    case MagnoliaLaneCapital = 'magnolia-lane-capital';

    case MaiaFinancial = 'maia-financial';

    case MapleCommercialFinance = 'maple-commercial-finance';

    case MoneyMe = 'moneyme';

    case Orix = 'orix';

    case QuestFinance = 'quest-finance';

    case SonderEquipmentFinance = 'sonder-equipment-finance';

    case ThornEquipmentFinance = 'thorn-equipment-finance';

    case Vestone = 'vestone';

    case VolkswagenFinancialServices = 'volkswagen-financial-services';

    case WestlawnFinance = 'westlawn-finance';

    case ZipBusiness = 'zip-business';

    public function toApplicationLender(): Lender
    {
        return Lender::whereSlug($this->value)->first() ?: throw new RuntimeException("No lender for slug {$this->value}");
    }
}
