<?php

namespace App\Models\Application;

use App\Lenders\Credentials\Credentials;
use App\Models\Application\Concerns\SupportsFeatures;
use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConnectorType extends Model
{
    use HasFactory;
    use SupportsFeatures;
    use HasSnowflakes;

    public const MORRIS = 'connector-submission-morris';

    public const NOW_FINANCE = 'connector-submission-now-finance';

    // Applies to both Pepper Consumer and Pepper Commercial
    public const PEPPER = 'connector-submission-pepper';

    public const PLENTI_SECURED = 'connector-submission-plenti-secured';

    public const PLENTI_UNSECURED = 'connector-submission-plenti-unsecured';

    public const SOCIETY_ONE = 'connector-submission-society-one';

    public const WISR = 'connector-submission-wisr';

    public const SIMPLE_KYC = 'connector-simple-kyc';

    public const MONEY_PLACE = 'connector-submission-money-place';

    public const FINANCE_ONE = 'connector-submission-finance-one';

    public const MONEY3 = 'connector-submission-money-3';

    public const MACQUARIE = 'connector-submission-macquarie';

    public const WESTPAC = 'connector-submission-westpac';

    public const CAPITAL = 'connector-submission-capital';

    protected $fillable = [
        'name',
        'description',
        'slug',
        'lender_submission_flow_slug',
        'active',
        'supported_loans',
    ];

    protected $casts = [
        'id' => 'string',
        'lender_id' => 'string',
        'name' => 'string',
        'description' => 'string',
        'slug' => 'string',
        'lender_submission_flow_slug' => 'string',
        'active' => 'boolean',
    ];

    public function lender(): BelongsTo
    {
        return $this->belongsTo(Lender::class);
    }

    /**
     * @param  \App\Models\Application\LenderQuoteAlgorithm|string  $lenderQuoteAlgorithm
     */
    public static function forLenderQuoteAlgorithm($lenderQuoteAlgorithm): ?self
    {
        $lenderQuoteAlgorithm = $lenderQuoteAlgorithm instanceof LenderQuoteAlgorithm
            ? $lenderQuoteAlgorithm
            : LenderQuoteAlgorithm::firstWhere('slug', $lenderQuoteAlgorithm);

        return $lenderQuoteAlgorithm->lenderSubmissionConnectorType ?? null;
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('active', true);
    }

    public function makeCredentials($settings): Credentials
    {
        $credentials = Credentials::forConnectorType($this);

        return call_user_func_array([$credentials, 'make'], [$settings]);
    }
}
