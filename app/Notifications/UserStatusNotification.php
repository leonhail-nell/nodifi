<?php

declare(strict_types=1);

namespace App\Notifications;

use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Slack\SlackMessage;

class UserStatusNotification extends Notification
{
    use Queueable;

    public function __construct(private User $user) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['slack'];
    }

    public function toSlack(object $notifiable): SlackMessage
    {
        $status = $this->user->active ? 'Activated' : 'Deactivated';

        return (new SlackMessage())
            ->headerBlock(sprintf('🚨 %s (%s) %s', $this->user->name, $this->user->email, $status))
            ->sectionBlock(function ($block) {
                $block->field("*Group:*\n{$this->user->defaultGroup?->name}")->markdown();
                $block->field("*CRM:*\n{$this->user->defaultGroup?->crm?->toLabel()}")->markdown();
                $block->field("*MyCRM ID:*\n{$this->user->mycrm_id}")->markdown();
            });
    }
}
