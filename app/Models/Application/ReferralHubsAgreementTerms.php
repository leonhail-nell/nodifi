<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class ReferralHubsAgreementTerms extends Model
{
    use HasFactory;
    use HasSnowflakes;
    use SoftDeletes;
}
