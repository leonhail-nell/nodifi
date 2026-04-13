<?php

namespace App\Models\Application;

use App\Models\Model;
use App\Traits\PatchesJsonAttribute;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssisterSubmission extends Model
{
    use HasFactory;
    use HasSnowflakes;
    use PatchesJsonAttribute;

    protected const FOREIGN_KEY_NAME = 'assister_submission_id';

    /** @var list<string> */
    protected $fillable = [
        'active',
        'external_reference',
        'external_data',
    ];

    public static function foreignKeyName()
    {
        return self::FOREIGN_KEY_NAME;
    }

    /*
     * ****************************************
     ! ADD RELATIONSHIPS IN getRelated Function
     'relationshipName' => 'relationship-name'
     * ****************************************
     */
    public function getRelated()
    {
        return [
            'application' => null,
            'assister' => null,
        ];
    }

    /**
     * @return BelongsTo<Application, $this>
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    /**
     * @return BelongsTo<Assister, $this>
     */
    public function assister(): BelongsTo
    {
        return $this->belongsTo(Assister::class);
    }

    public function getCasts()
    {
        return $this->casts;
    }

    public function scopeActive($query)
    {
        return $query->where('active', 1);
    }

    public function setExternalDataAttribute($value)
    {
        $this->attributes['external_data'] = $this->patchField('external_data', $value);
    }

    public function isActive(): bool
    {
        return $this->active === 1;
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
            'application_id' => 'string',
            'assister_id' => 'string',
            'active' => 'integer',
            'external_reference' => 'string',
            'external_data' => 'array',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }
}
