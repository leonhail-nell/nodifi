<?php

namespace App\Models\Application;

use App\Models\Model;
use App\Nodifi\FamResources;
use Flat3\Lodata\Attributes\LodataDateTimeOffset;
use Flat3\Lodata\Attributes\LodataIdentifier;
use Flat3\Lodata\Attributes\LodataRelationship;
use Flat3\Lodata\Attributes\LodataString;
use Flat3\Lodata\Attributes\LodataTypeIdentifier;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[
    LodataIdentifier('Kinds'),
    LodataTypeIdentifier('Kind'),
    LodataString(name: 'id', key: true, computed: true),
    LodataString(name: 'name', source: 'name'),
    LodataDateTimeOffset(name: 'created_at', source: 'created_at'),
    LodataDateTimeOffset(name: 'updated_at', source: 'updated_at'),
]
class Kind extends Model
{
    use HasFactory;

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'kind_id';

    public $incrementing = false;

    // default `type`
    public $type = 'kinds';

    // base `route`
    public $baseRoute = 'kinds';

    /** @var list<string> */
    protected $fillable = [
        'name',
        'parent_kind_id',
        'deactivated_at',
    ];

    /**
     * Primary key type.
     *
     * @var string
     */
    protected $keyType = 'string';

    public static function foreignKeyName()
    {
        return Kind::FOREIGN_KEY_NAME;
    }

    public static function resource($name, $id)
    {
        $prefix = FamResources::getReferencePrefix($name);
        $id = "{$prefix}-".(string) $id;

        return static::firstWhere([
            'id' => $id,
            'resource' => $name,
        ]);
    }

    /*
     * ****************************************
     ! PLEASE ADD NEW RELATIONSHIP IN getRelated Function
     'relationshipName' => 'relationship-name'
     * ****************************************
     */
    public function getRelated()
    {
        return [
            'loans' => null,
            'people' => null,
            'businesses' => null,
            'purchases' => null,
            'assets' => null,
            'liabilities' => null,
            'incomes' => null,
            'expenses' => null,
            'references' => null,
            'parts' => null,
            'parent' => null,
            'children' => null,
            'financialLogs' => null,
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    /**
     * @return HasMany<Loan, $this>
     */
    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    /**
     * @return HasMany<Person, $this>
     */
    public function people(): HasMany
    {
        return $this->hasMany(Person::class);
    }

    /**
     * @return HasMany<Business, $this>
     */
    public function businesses(): HasMany
    {
        return $this->hasMany(Business::class);
    }

    /**
     * @return HasMany<FinancialLog, $this>
     */
    #[LodataRelationship('FinancialLogs')]
    public function financialLogs(): HasMany
    {
        return $this->hasMany(FinancialLog::class);
    }

    /**
     * @return HasMany<Purchase, $this>
     */
    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class);
    }

    /**
     * @return HasMany<Asset, $this>
     */
    public function assets(): HasMany
    {
        return $this->hasMany(Asset::class);
    }

    /**
     * @return HasMany<Liability, $this>
     */
    public function liabilities(): HasMany
    {
        return $this->hasMany(Liability::class);
    }

    /**
     * @return HasMany<Income, $this>
     */
    public function incomes(): HasMany
    {
        return $this->hasMany(Income::class);
    }

    /**
     * @return HasMany<Expense, $this>
     */
    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }

    /**
     * @return HasMany<Reference, $this>
     */
    public function references(): HasMany
    {
        return $this->hasMany(Reference::class);
    }

    /**
     * @return HasMany<Part, $this>
     */
    public function parts(): HasMany
    {
        return $this->hasMany(Part::class);
    }

    /**
     * @return BelongsTo<Kind, $this>
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Kind::class, 'parent_kind_id');
    }

    /**
     * @return HasMany<Kind, $this>
     */
    public function children(): HasMany
    {
        return $this->hasMany(Kind::class, 'parent_kind_id');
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
            'name' => 'string',
            'resource' => 'string',
            'parent_kind_id' => 'string',
            'deactivated_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }
}
