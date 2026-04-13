<?php

namespace App\Models\Application;

use App\Enums\ConnectorTypeSlug;
use App\Enums\LenderFeature;
use App\Lenders\Credentials\Credentials;
use App\Models\Application\Concerns\SupportsFeatures;
use App\Models\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;

class ConnectorType extends Model
{
    use HasFactory;
    use SupportsFeatures;

    public const MORRIS = ConnectorTypeSlug::Morris->value;

    public const NOW_FINANCE = ConnectorTypeSlug::NowFinance->value;

    // Applies to both Pepper Consumer and Pepper Commercial
    public const PEPPER = ConnectorTypeSlug::Pepper->value;

    public const PLENTI_SECURED = ConnectorTypeSlug::PlentiSecured->value;

    public const PLENTI_UNSECURED = ConnectorTypeSlug::PlentiUnsecured->value;

    public const SOCIETY_ONE = ConnectorTypeSlug::SocietyOne->value;

    public const WISR = ConnectorTypeSlug::Wisr->value;

    public const SIMPLE_KYC = ConnectorTypeSlug::SimpleKyc->value;

    public const MONEY_PLACE = ConnectorTypeSlug::MoneyPlace->value;

    public const FINANCE_ONE = ConnectorTypeSlug::FinanceOne->value;

    public const MONEY3 = ConnectorTypeSlug::Money3->value;

    public const MACQUARIE = ConnectorTypeSlug::Macquarie->value;

    public const WESTPAC = ConnectorTypeSlug::Westpac->value;

    public const CAPITAL = ConnectorTypeSlug::Capital->value;

    /** @var list<string> */
    protected $fillable = [
        'name',
        'description',
        'slug',
        'lender_submission_flow_slug',
        'active',
        'supported_loans',
    ];

    /**
     * @param  LenderQuoteAlgorithm|string  $lenderQuoteAlgorithm
     */
    public static function forLenderQuoteAlgorithm($lenderQuoteAlgorithm): ?self
    {
        $lenderQuoteAlgorithm = $lenderQuoteAlgorithm instanceof LenderQuoteAlgorithm
            ? $lenderQuoteAlgorithm
            : LenderQuoteAlgorithm::firstWhere('slug', $lenderQuoteAlgorithm);

        return $lenderQuoteAlgorithm->lenderSubmissionConnectorType ?? null;
    }

    /**
     * @return BelongsTo<Lender, $this>
     */
    public function lender(): BelongsTo
    {
        return $this->belongsTo(Lender::class);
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

    /**
     * @return Collection<LenderFeature>
     */
    public function lenderFeatures(): Collection
    {
        return collect(LenderFeature::cases())
            ->filter(fn ($feature) => $this->supports($feature))
            ->values();
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'string',
            'lender_id' => 'string',
            'name' => 'string',
            'description' => 'string',
            'slug' => 'string',
            'lender_submission_flow_slug' => 'string',
            'active' => 'boolean',
        ];
    }
}
