<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;
use App\Models\Application\Application;
use App\Models\Application\Kind;
use App\Models\Application\Loan;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Models\Application\Reference;

class Part extends Model
{
    // No mass assignment.
    protected $fillable = [
        'priority'
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'priority' => 'integer',
    ];

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'part_id';

    /*
     * ****************************************
     ! PLEASE ADD NEW RELATIONSHIP IN getRelated Function
     'relationshipName' => 'relationship-name'
     * ****************************************
     */
    public function getRelated()
    {
        return [
            'application'    => null,
            'kind'           => null,
            'parent'         => null,
            'child'          => null,
            'validations'    => null,
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    public function application() {
        return $this->belongsTo(Application::class);
    }

    public function kind() {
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
        return $this->morphMany('\App\Models\Application\Validation', 'validatable');
    }
}
