<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use App\Models\Application\Note;
use App\User;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * Provides scratchpad functionality to noteable models.
 *
 * @mixin \Illuminate\Database\Eloquent\Model
 */
trait HasScratchpad
{
    /**
     * Get the scratchpad notes for this entity.
     * Uses MorphMany to support firstOrCreate() - business logic ensures only one scratchpad exists.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany<\App\Models\Application\Note, $this>
     */
    public function scratchpad(): MorphMany
    {
        return $this->morphMany(Note::class, 'noteable')
            ->where('is_scratchpad', true);
    }

    /**
     * Get or create the scratchpad for this entity.
     */
    public function getOrCreateScratchpad(User $user): Note
    {
        /** @var Note $scratchpad */
        $scratchpad = $this->scratchpad()->firstOrCreate(
            ['is_scratchpad' => true],
            [
                'subject' => 'Scratchpad',
                'content' => '',
                'public' => false,
                'created_by_id' => $user->id,
            ],
        );

        $scratchpad->loadMissing(['createdBy', 'updatedBy']);

        return $scratchpad;
    }
}
