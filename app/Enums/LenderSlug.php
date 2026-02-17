<?php

namespace App\Enums;

use App\Enums\Concerns\TriesFromNull;
use App\Models\Application\Application;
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
    use Options, TriesFromNull;

    case AblCorpFinance = 'abl-corp-finance';

    case AdelaideBank = 'adelaide-bank';

    case AffordableCarLoans = 'affordable-car-loans';

    case AFS = 'afs';

    case AlexBank = 'alex-bank';

    case AlleasingPtyLtd = 'alleasing';

    case AlpheraFinancialServices = 'alphera-financial-services';

    case AMMF = 'ammf';

    case Amp = 'amp';

    case ANZ = 'anz';

    case Angle = 'angle';

    case ApricityFinanceGroup = 'apricity-finance-group';

    case ArCashFlow = 'ar-cash-flow';

    case AttvestFinance = 'attvest-finance';

    case Azora = 'azora';

    case Banjo = 'banjo';

    case BankOfMelbourne = 'bom';

    case BankOfQueensland = 'boq';

    case BankOfQueenslandEquipmentFinance = 'boq-ef';

    case BankOfQueenslandSpecialist = 'boq-specialist';

    case BankSa = 'bank-sa';

    case BankWest = 'bank-west';

    case BendigoBank = 'bendigo-bank';

    case BigstoneCapital = 'bigstone-capital';

    case Bizcap = 'bizcap';

    case BrandedFinancialServices = 'branded-financial-services';

    case BroadwayLeasing = 'broadway-leasing';

    case BusinessFuel = 'business-fuel';

    case CanonFinance = 'canon-finance';

    case Capital = 'capital';

    case CircuitFinance = 'circuit-finance';

    case CNHIndustrialCapital = 'cnh-industrial-capital';

    case CoexCapital = 'coex-capital';

    case CollegeCapital = 'college-capital';

    case CommercialEquityGroup = 'commercial-equity-group';

    case CommonwealthBank = 'cba';

    case ConsolidatedFinanceGroup = 'consolidated-finance-group';

    case DeLageLanden = 'de-lage-landen';

    case Dynamoney = 'dynamoney';

    case EclipxCommercial = 'eclipx-commercial';

    case Earlypay = 'earlypay';

    case EquityOneMortgageFund = 'equity-one-mortgage-fund';

    case FidelityCapital = 'fidelity-capital';

    case FinanceOne = 'finance-one';

    case Finplant = 'finplant';

    case FirstMac = 'first-mac';

    case FlexiCommercial = 'flexi';

    case FleetPartners = 'fleet-partners';

    case FujiXerox = 'fuji-xerox';

    case GandG = 'g-and-g';

    case GeFinance = 'ge-finance';

    case GraemeFrankWalters = 'graeme-frank-walters';

    case GreenLightAuto = 'green-light-auto';

    case Grenke = 'grenke';

    case GrowFinanceGroup = 'grow-finance-group';

    case HermesCapital = 'hermes-capital';

    case HomesecFinance = 'homesec-finance';

    case HondaFinance = 'honda-finance';

    case Ing = 'ing';

    case Interleasing = 'interleasing';

    case IronCapital = 'iron-capital';

    case JudoBank = 'judo-bank';

    case Latitude = 'latitude';

    case Liberty = 'liberty';

    case Lumi = 'lumi';

    case Macquarie = 'macquarie';

    case MagnoliaLaneCapital = 'magnolia-lane-capital';

    case MaiaFinancial = 'maia-financial';

    case MapleCommercialFinance = 'maple-commercial-finance';

    case MeBank = 'me-bank';

    case Medfin = 'medfin';

    case MercedesBenzFinancialServices = 'mercedes-benz-financial-services';

    case Metro = 'metro';

    case Money3 = 'money-3';

    case MoneyMe = 'moneyme';

    case MoneyMeAutopay = 'moneyme-autopay';

    case MoneyPlace = 'money-place';

    case MoneyTech = 'money-tech';

    case Morris = 'morris';

    case Moula = 'moula';

    case Multipli = 'multipli';

    case NAB = 'nab';

    case NjCapitalInvestment = 'nj-capital-investment';

    case NissanFinance = 'nissan-finance';

    case NowFinance = 'now-finance';

    case OctetFinance = 'octet-finance';

    case OnDeck = 'ondeck';

    case Orix = 'orix';

    case Other = 'other';

    case PaccarFinance = 'paccar-finance';

    case Pepper = 'pepper';

    case Plenti = 'plenti';

    case PrairieDog = 'prairie-dog';

    case Prospa = 'prospa';

    case Quadrent = 'quadrent';

    case QuestFinance = 'quest-finance';

    case Resimac = 'resimac';

    case Scotpac = 'scotpac';

    case SelfcoLeasing = 'selfco';

    case ServiceFinanceCorporation = 'service-finance-corporation';

    case Shift = 'shift';

    case SilverChefRentals = 'silver-chef-rentals';

    case SocietyOne = 'society-one';

    case SonderEquipmentFinance = 'sonder-equipment-finance';

    case SpeedyBusiness = 'speedy-business';

    case StGeorge = 'st-george';

    case SummitFleetLeasing = 'summit-fleet-leasing';

    case Suncorp = 'suncorp';

    case ThornEquipmentFinance = 'thorn-equipment-finance';

    case TimFinance = 'tim-finance';

    case ToyotaFinance = 'toyota-finance';

    case TradePlus24 = 'trade-plus-24';

    case Vestone = 'vestone';

    case VolkswagenFinancialServices = 'volkswagen-financial-services';

    case WestlawnFinance = 'westlawn-finance';

    case Westpac = 'westpac';

    case Wisr = 'wisr';

    case ZipBusiness = 'zip-business';

    case FinanceOneCommercial = 'finance-one-commercial';

    public static function fromApplication(Application $application): ?self
    {
        return self::tryFrom($application->loan->actualLender->slug ?? '');
    }

    public function toApplicationLender(): Lender
    {
        return Lender::whereSlug($this->value)->first() ?: throw new RuntimeException("No lender for slug {$this->value}");
    }
}
