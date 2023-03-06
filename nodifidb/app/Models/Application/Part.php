<?php

namespace App\Models\Application;

use App\Models\Concerns\CastsEnums;
use App\Models\Model;
use App\Nodifi\Enum\Kinds\Part as PartKind;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Part extends Model
{
    use CastsEnums;
    use HasFactory;

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'part_id';

    // default `type`
    public $type = 'parts';

    // No mass assignment.
    protected $fillable = [
        'priority',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'priority' => 'integer',
    ];

    /*
     * ****************************************
     ! PLEASE ADD NEW RELATIONSHIP IN getRelated Function
     'relationshipName' => 'relationship-name'
     * ****************************************
     */
    public function getRelated()
    {
        return [
            'application' => null,
            'kind' => null,
            'parent' => null,
            'child' => null,
            'validations' => null,
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function kind()
    {
        return $this->belongsTo(Kind::class);
    }

    public function parent()
    {
        return $this->morphTo('parent_partable');
    }

    public function child()
    {
        return $this->morphTo('child_partable');
    }

    public static function foreignKeyName()
    {
        return self::FOREIGN_KEY_NAME;
    }

    public function validations()
    {
        return $this->morphMany(Validation::class, 'validatable');
    }

    public function getKindTypeAttribute(): ?PartKind
    {
        return $this->getEnum(PartKind::class, $this->kind_id);
    }
}
