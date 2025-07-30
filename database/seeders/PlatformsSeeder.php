<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums;
use App\Models\Application\Group;
use App\Models\Application\Platform;
use App\Models\Application\PlatformDomain;
use App\Nodifi\Facades\NodifiData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Date;

class PlatformsSeeder extends Seeder
{
    public function run(): void
    {
        $now = Date::now();

        Platform::insertOrIgnore([
            [
                'id' => Enums\Platform::Nodifi->id(),
                'name' => 'Nodifi',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => Enums\Platform::Afx->id(),
                'name' => 'Asset Finance Exchange',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => Enums\Platform::IntroducerPortal->id(),
                'name' => 'Introducer Portal',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => Enums\Platform::CustomerPortal->id(),
                'name' => 'Customer Portal',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        PlatformDomain::insertOrIgnore(
            collect()
                ->mergeWhen(NodifiData::isInProduction(), [
                    [
                        'platform_id' => Enums\Platform::Nodifi->id(),
                        'group_id' => null,
                        'domain' => 'app.nodifi.cloud',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                    [
                        'platform_id' => Enums\Platform::Afx->id(),
                        'group_id' => null,
                        'domain' => 'portal.assetfinance.exchange',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                    [
                        'platform_id' => Enums\Platform::Afx->id(),
                        'group_id' => null,
                        'domain' => 'portal.assetfinanceexchange.com.au',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                    [
                        'platform_id' => Enums\Platform::IntroducerPortal->id(),
                        'group_id' => null,
                        'domain' => 'partner.broker',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                    [
                        'platform_id' => Enums\Platform::CustomerPortal->id(),
                        'group_id' => null,
                        'domain' => 'portal.broker',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                ])
                ->mergeWhen(NodifiData::isInStaging(), [
                    [
                        'platform_id' => Enums\Platform::Nodifi->id(),
                        'group_id' => null,
                        'domain' => 'app.stg.nodifi.cloud',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                    [
                        'platform_id' => Enums\Platform::Afx->id(),
                        'group_id' => null,
                        'domain' => 'portal.stg.assetfinance.exchange',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                    [
                        'platform_id' => Enums\Platform::Afx->id(),
                        'group_id' => null,
                        'domain' => 'portal.stg.assetfinanceexchange.com.au',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                    [
                        'platform_id' => Enums\Platform::IntroducerPortal->id(),
                        'group_id' => null,
                        'domain' => 'stg.partner.broker',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                    [
                        'platform_id' => Enums\Platform::CustomerPortal->id(),
                        'group_id' => null,
                        'domain' => 'stg.portal.broker',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                ])
                ->mergeWhen(App::environment('review'), [
                    [
                        'platform_id' => Enums\Platform::Nodifi->id(),
                        'group_id' => null,
                        'domain' => env('REVIEW_TENANT_DOMAIN'),
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                    [
                        'platform_id' => Enums\Platform::Afx->id(),
                        'group_id' => null,
                        'domain' => env('REVIEW_AFX_DOMAIN'),
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                    [
                        'platform_id' => Enums\Platform::IntroducerPortal->id(),
                        'group_id' => Group::firstWhere('slug', 'lmg')?->id,
                        'domain' => env('REVIEW_INTRODUCER_PORTAL_DOMAIN'),
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                    [
                        'platform_id' => Enums\Platform::CustomerPortal->id(),
                        'group_id' => Group::firstWhere('slug', 'lmg')?->id,
                        'domain' => env('REVIEW_CUSTOMER_PORTAL_DOMAIN'),
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                ])
                ->mergeWhen(App::isLocal() || App::runningUnitTests(), [
                    [
                        'platform_id' => Enums\Platform::Nodifi->id(),
                        'group_id' => null,
                        'domain' => 'nodifi-portal.test',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                    [
                        'platform_id' => Enums\Platform::Afx->id(),
                        'group_id' => null,
                        'domain' => 'asset-finance-exchange.test',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                    [
                        'platform_id' => Enums\Platform::IntroducerPortal->id(),
                        'group_id' => 1,
                        'domain' => 'pilot.introducer.test',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                    [
                        'platform_id' => Enums\Platform::IntroducerPortal->id(),
                        'group_id' => 1,
                        'domain' => 'portal.introducer.test',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                    [
                        'platform_id' => Enums\Platform::CustomerPortal->id(),
                        'group_id' => null,
                        'domain' => 'portal.customer.test',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                ])
                ->all()
        );
    }
}
