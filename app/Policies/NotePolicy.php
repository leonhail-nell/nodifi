<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Application\Application;
use App\Models\Application\Note;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\User;

final class NotePolicy
{
    public function __construct(protected ApplicationPolicy $applicationPolicy) {}

    public function before(User $user, string $ability): ?bool
    {
        return $this->applicationPolicy->before($user, $ability);
    }

    public function view(User $user, Note $note): bool
    {
        if (is_null($noteable = $note->noteable)) {
            return false;
        }

        // Check if user can view the parent entity
        return match ($noteable::class) {
            Application::class => $this->applicationPolicy->view($user, $noteable),
            default => $user->can('view', $noteable),
        };
    }

    public function create(User $user, Application|Individual|Organisation $noteable): bool
    {
        return match ($noteable::class) {
            Application::class => $this->applicationPolicy->update($user, $noteable),
            default => $user->can('create', $noteable),
        };
    }

    public function update(User $user, Note $note): bool
    {
        if (is_null($noteable = $note->noteable)) {
            return false;
        }

        return match ($noteable::class) {
            Application::class => $this->applicationPolicy->update($user, $noteable),
            default => $user->can('update', $noteable),
        };
    }

    public function delete(User $user, Note $note): bool
    {
        if (is_null($noteable = $note->noteable)) {
            return false;
        }

        return match ($noteable::class) {
            Application::class => $this->applicationPolicy->delete($user, $noteable),
            default => $user->can('update', $noteable),
        };
    }
}
