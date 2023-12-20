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

    case AFS = 'afs';

    case AlexBank = 'alex-bank';

    case AMMF = 'ammf';

    case ANZ = 'anz';

    case Angle = 'angle';

    case Capital = 'capital';

    case FinanceOne = 'finance-one';

    case FirstMac = 'first-mac';

    case FlexiCommercial = 'flexi';

    case Dynamoney = 'dynamoney';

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

    public function toApplicationLender(): Lender
    {
        return Lender::whereSlug($this->value)->first() ?: throw new RuntimeException("No lender for slug {$this->value}");
    }
}
