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
    protected $fillable = [];

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'part_id';

    public function getRelated()
    {
        return [
            'application'    => null,
            'kind'           => null,
            'parent'         => null,
            // 'parentLoan'     => 'parent-loan',
            // 'parentBusiness' => 'parent-business',
            'child'          => null,
            // 'childBusiness'  => 'child-business',
            // 'childPerson'    => 'child-person',
            // 'childReference' => 'child-reference',
        ];
    }

    public function application() {
        return $this->belongsTo(Application::class);
    }

    public function kind() {
        return $this->belongsTo(Kind::class);
    }

    // * ---- PARENT -----------------------------------------------------------------------------------
    // * NOTE: This function will result in an error if there isn't any record related.
    public function parent()
    {
        return $this->morphTo('parent_partable');
    }

    // public function parentLoan()
    // {
    //     return $this->first()->where('parent_partable_type', 'loans');
    // }

    // public function parentBusiness()
    // {
    //     return $this->first()->where('parent_partable_type', 'businesses');
    // }

    // * ---- CHILDREN -----------------------------------------------------------------------------------
    // * NOTE: This function will result in an error if there isn't any record related.
    public function child()
    {
        return $this->morphTo('child_partable');
    }

    // public function childBusiness()
    // {
    //     return $this->first()->where('child_partable_type', 'businesses');
    // }

    // public function childPerson()
    // {
    //     return $this->first()->where('child_partable_type', 'people');
    // }

    // public function childReference()
    // {
    //     return $this->first()->where('child_partable_type', 'references');
    // }

    public static function foreignKeyName()
    {
        return self::FOREIGN_KEY_NAME;
    }
}
