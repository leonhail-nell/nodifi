<?php

namespace App\Models\Application;

use App\Lenders\Credentials\Credentials;
use App\Models\Application\Concerns\SupportsFeatures;
use App\Models\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ConnectorType extends Model
{
    use HasFactory;
    use SupportsFeatures;

    public const MORRIS_SECURED = 'connector-submission-asset-morris';

    public const NOW_FINANCE_UNSECURED = 'connector-submission-personal-now-finance';

    // Applies to both Pepper Consumer and Pepper Commercial
    public const PEPPER_SECURED = 'connector-submission-asset-pepper';

    public const PLENTI_SECURED = 'connector-submission-asset-plenti';

    public const PLENTI_UNSECURED = 'connector-submission-personal-plenti';

    public const SOCIETY_ONE_UNSECURED = 'connector-submission-personal-society-one';

    public const WISR_SECURED = 'connector-submission-asset-wisr-auto';

    public const WISR_UNSECURED = 'connector-submission-personal-wisr';

    public const SIMPLE_KYC = 'connector-simple-kyc';

    public const MONEY_PLACE = 'connector-submission-money-place';

    protected $fillable = [
        'name',
        'description',
        'slug',
        'lender_submission_flow_slug',
        'active',
        'supported_loans',
    ];

    protected $casts = [
        'id' => 'integer',
        'name' => 'string',
        'description' => 'string',
        'slug' => 'string',
        'lender_submission_flow_slug' => 'string',
        'active' => 'boolean',
    ];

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
