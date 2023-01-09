<?php

namespace App\Models\Application;

use App\Nodifi\Lenders\Credentials\Credentials;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ConnectorType extends Model
{
    public const NOW_FINANCE_PERSONAL = 'connector-submission-personal-now-finance';

    public const PEPPER_ASSET = 'connector-submission-asset-pepper';

    public const PLENTI_ASSET = 'connector-submission-asset-plenti';

    public const PLENTI_PERSONAL = 'connector-submission-personal-plenti';

    public const SOCIETY_ONE_PERSONAL = 'connector-submission-personal-society-one';

    public const MORRIS_ASSET = 'connector-submission-asset-morris';

    public const WISR_ASSET = 'connector-submission-asset-wisr-auto';

    public const WISR_PERSONAL = 'connector-submission-personal-wisr';

    protected $fillable = [
        'name',
        'description',
        'slug',
        'lender_submission_flow_slug',
        'active',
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
