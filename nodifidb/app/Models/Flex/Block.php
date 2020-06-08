<?php

namespace App\Models\Flex;

class Block extends FlexModel
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = "{prefix}blocks";

    public function step() {
        return $this->belongsTo("$this->modelPath\Step");
    }

    public function component() {
        return $this->belongsTo("$this->modelPath\Component");
    }

    public function space() {
        return $this->belongsTo("$this->modelPath\Space");
    }

    public function subscriptions() {
        $customTable = $this->prefix() . "block_subscription";

        return $this->belongsToMany("$this->modelPath\Subscription", $customTable);
    }
}
