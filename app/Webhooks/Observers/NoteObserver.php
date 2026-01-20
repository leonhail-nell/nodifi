<?php

declare(strict_types=1);

namespace App\Webhooks\Observers;

use App\Models\Application\Application;
use App\Models\Application\Note;
use App\Models\Model;
use App\Models\Webhooks\WebhookSubscription;
use App\Webhooks\Concerns\DispatchesWebhook;
use App\Webhooks\Data\NoteCreated;
use App\Webhooks\Enums\WebhookEvent;
use Ramsey\Uuid\UuidInterface;

/**
 * @extends ConditionalWebhookObserver<Note>
 */
final class NoteObserver extends ConditionalWebhookObserver
{
    /**
     * @use DispatchesWebhook<\App\Models\Application\Note>
     */
    use DispatchesWebhook;

    public function created(Note $note): void
    {
        if (! $note->noteable instanceof Application) {
            return;
        }

        WebhookSubscription::where('group_id', $note->noteable->referredBy?->defaultGroup?->id)
            // Explicitly exclude MyCRM entries
            ->whereNotNull('group_id')
            ->active()
            ->forEvent(WebhookEvent::NoteCreated->value)
            ->each(function (WebhookSubscription $webhookSubscription) use ($note) {
                // Don't send the webhook if the note was created by the subscribed group.
                if ($webhookSubscription->group_id === $note->createdBy->defaultGroup?->id) {
                    return;
                }

                $this->dispatchWebhook(
                    subscription: $webhookSubscription,
                    payloadFactory: fn (UuidInterface $uuid) => NoteCreated::make($uuid, $note),
                    model: $note,
                );
            });
    }

    protected function shouldDispatch(Model $model): bool
    {
        return $model->noteable instanceof Application && $model->public;
    }
}
