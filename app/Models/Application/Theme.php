<?php

namespace App\Models\Application;

use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Theme extends Model
{
    use HasFactory;

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'active_theme_id';

    /** @var list<string> */
    protected $fillable = [];

    public static function foreignKeyName()
    {
        return Theme::FOREIGN_KEY_NAME;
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
            'organisation' => null,
            'groups' => null,
        ];
    }

    /**
     * @return BelongsTo<GroupOrganisation, $this>
     */
    public function organisation(): BelongsTo
    {
        return $this->belongsTo(GroupOrganisation::class);
    }

    /**
     * @return BelongsToMany<Group, $this>
     */
    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(Group::class, 'group_theme');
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
            'organisation_id' => 'string',
            'name' => 'string',
            'slug' => 'string',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }
}
