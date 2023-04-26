<?php

declare(strict_types=1);

namespace App\Nodifi\Enum;

enum RoleName: string
{
    case Admin = 'admin';

    case TenantAppManager = 'tenant-app-manager';

    case TenantAppViewer = 'tenant-app-viewer';

    case TenantUserManager = 'tenant-user-manager';

    case GroupAppManager = 'group-app-manager';

    case GroupAppViewer = 'group-app-viewer';

    case GroupUserManager = 'group-user-manager';

    case GroupAppSupport = 'group-app-support';

    case Registered = 'registered';

    case Broker = 'broker';

    case Dealer = 'dealer';

    case Base = 'base';
}
