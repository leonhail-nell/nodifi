<?php

declare(strict_types=1);

namespace App\Lodata\Models;

use App\Lodata\LodataReadonly;
use App\Models\Application\ReferralHub as NodifiReferralHub;
use Flat3\Lodata\Attributes\LodataIdentifier;
use Flat3\Lodata\Attributes\LodataInt64;
use Flat3\Lodata\Attributes\LodataString;
use Flat3\Lodata\Attributes\LodataTypeIdentifier;

#[
    LodataIdentifier('ReferralHubs'),
    LodataTypeIdentifier('ReferralHub'),
    LodataInt64(name: 'id', key: true, computed: true),
    LodataString(name: 'name', source: 'name'),
]
class ReferralHub extends NodifiReferralHub implements LodataReadonly {}
