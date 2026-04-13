<?php

namespace App\Models\Flex;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * @property string $name
 */
#[Table('flx1_subscriptions')]
class Subscription extends Model
{
    use HasFactory;

    protected const FOREIGN_KEY_NAME = 'subscription_id';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
    ];

    public static function foreignKeyName()
    {
        return Subscription::FOREIGN_KEY_NAME;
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
            'blocks' => null,
        ];
    }

    /**
     * @return BelongsToMany<Block, $this>
     */
    public function blocks(): BelongsToMany
    {
        return $this->belongsToMany(Block::class, vsprintf('%s_%s', [
            'flx1_block',
            'flx1_subscription',
        ]));
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'name' => 'string',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }
}
