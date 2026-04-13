<?php

namespace App\Models\Application;

use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Role extends Model
{
    use HasFactory;

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'approle_id';

    /**
     * Do not automatically manage timestamps by Eloquent.
     *
     * @var bool
     */
    public $timestamps = false;

    // default `type`
    public $type = 'approles';

    // base `route`
    public $baseRoute = 'approles';

    /** @var list<string> */
    protected $fillable = [
        'name',
    ];

    protected $table = 'approles';

    public static function getRelated()
    {
        return [
        ];
    }

    public static function foreignKeyName()
    {
        return Role::FOREIGN_KEY_NAME;
    }

    public function getCasts()
    {
        return $this->casts;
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
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }
}
