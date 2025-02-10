<?php

namespace App\Models\Application;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Model;
use Flat3\Lodata\Attributes\LodataDateTimeOffset;
use Flat3\Lodata\Attributes\LodataIdentifier;
use Flat3\Lodata\Attributes\LodataInt64;
use Flat3\Lodata\Attributes\LodataRelationship;
use Flat3\Lodata\Attributes\LodataString;
use Flat3\Lodata\Attributes\LodataTypeIdentifier;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[
    LodataIdentifier('Kinds'),
    LodataTypeIdentifier('Kind'),
    LodataInt64(name: 'id', key: true, computed: true),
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

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'string',
        'name' => 'string',
        'resource' => 'string',
        'parent_kind_id' => 'string',
        'deactivated_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public static function foreignKeyName()
    {
        return Kind::FOREIGN_KEY_NAME;
    }

    public static function resource($name, $id)
    {
        $prefix = Resources::getReferencePrefix($name);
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

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    public function people(): HasMany
    {
        return $this->hasMany(Person::class);
    }

    public function businesses(): HasMany
    {
        return $this->hasMany(Business::class);
    }

    #[LodataRelationship('FinancialLogs')]
    public function financialLogs(): HasMany
    {
        return $this->hasMany(FinancialLog::class);
    }

    public function splits(): HasMany
    {
        return $this->hasMany(Split::class);
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class);
    }

    public function assets(): HasMany
    {
        return $this->hasMany(Asset::class);
    }

    public function liabilities(): HasMany
    {
        return $this->hasMany(Liability::class);
    }

    public function incomes(): HasMany
    {
        return $this->hasMany(Income::class);
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }

    public function references(): HasMany
    {
        return $this->hasMany(Reference::class);
    }

    public function parts(): HasMany
    {
        return $this->hasMany(Part::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Kind::class, 'parent_kind_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Kind::class, 'parent_kind_id');
    }
}
