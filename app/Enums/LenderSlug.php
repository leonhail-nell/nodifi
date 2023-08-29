<?php

namespace App\Enums;

use ArchTech\Enums\Options;

enum LenderSlug: string
{
    use Options;

    case AFS = 'afs';

    case AlexBank = 'alex-bank';

    case AMMF = 'ammf';

    case ANZ = 'anz';

    case Angle = 'angle';

    case Capital = 'capital';

    case FinanceOne = 'finance-one';

    case FirstMac = 'first-mac';

    case FlexiCommercial = 'flexi';

    case Grow = 'grow';

    case Latitude = 'latitude';

    case Liberty = 'liberty';

    case Macquarie = 'macquarie';

    case Metro = 'metro';

    case Money3 = 'money-3';

    case MoneyPlace = 'money-place';

    case Morris = 'morris';

    case NAB = 'nab';

    case NowFinance = 'now-finance';

    case Other = 'other';

    case Pepper = 'pepper';

    case Plenti = 'plenti';

    case Resimac = 'resimac';

    case SelfcoLeasing = 'selfco';

    case SocietyOne = 'society-one';

    case Westpac = 'westpac';

    case Wisr = 'wisr';
}
