<?php

declare(strict_types=1);

namespace App\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum ConnectorTypeSlug: string
{
    case Capital = 'connector-submission-capital';

    case FinanceOne = 'connector-submission-finance-one';

    case Macquarie = 'connector-submission-macquarie';

    case Money3 = 'connector-submission-money-3';

    case MoneyPlace = 'connector-submission-money-place';

    case Morris = 'connector-submission-morris';

    case NowFinance = 'connector-submission-now-finance';

    case Pepper = 'connector-submission-pepper';

    case PlentiSecured = 'connector-submission-plenti-secured';

    case PlentiUnsecured = 'connector-submission-plenti-unsecured';

    case SimpleKyc = 'connector-simple-kyc';

    case SocietyOne = 'connector-submission-society-one';

    case Westpac = 'connector-submission-westpac';

    case Wisr = 'connector-submission-wisr';
}
