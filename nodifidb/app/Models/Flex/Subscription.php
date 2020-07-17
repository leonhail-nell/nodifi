<?php

namespace App\Models\Flex;

class Subscription extends FlexModel
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = "{prefix}subscriptions";

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['name'];

    public function getRelated() {
        return [
            'blocks' => null,
        ];
    }

    public function blocks() {
        $customTable = $this->prefix() . "block_subscription";

        return $this->belongsToMany("$this->modelPath\Block", $customTable);
    }
}