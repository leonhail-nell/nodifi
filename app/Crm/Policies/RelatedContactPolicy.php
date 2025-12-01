<?php

declare(strict_types=1);

namespace App\Crm\Policies;

use App\Models\Application\Application;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Models\Crm\RelatedContact;
use App\Policies\ApplicationPolicy;
use App\User;
use Illuminate\Auth\Access\Response;

final readonly class RelatedContactPolicy
{
    public function __construct(
        private CrmEntityPolicy $crmEntityPolicy,
        private ApplicationPolicy $applicationPolicy,
    ) {}

    private static function contactError(string $operation): string
    {
        return sprintf('You do not have access to the individual or business to %s the related contact.', $operation);
    }

    private static function applicationError(string $operation): string
    {
        return sprintf('You do not have access to the application to %s the related contact.', $operation);
    }

    public function before(User $user): ?bool
    {
        return $this->crmEntityPolicy->before($user);
    }

    public function viewAny(User $user): bool
    {
        return $this->crmEntityPolicy->viewAny($user);
    }

    /**
     *  The user must be able to view the application and also be a part of the broker group that owns
     *  the individual or business that is related to the application.
     */
    public function view(User $user, RelatedContact $relatedContact): Response
    {
        if (! $this->applicationPolicy->view($user, $relatedContact->application)) {
            return Response::deny(self::applicationError(__FUNCTION__));
        }

        if (! $this->crmEntityPolicy->view($user, $relatedContact->contact)) {
            return Response::deny(self::contactError(__FUNCTION__));
        }

        return Response::allow();
    }

    public function create(User $user, Application $application, Individual|Organisation $contact): Response
    {
        return $this->checkAccessToApplicationAndContact($user, $application, $contact, __FUNCTION__);
    }

    public function update(User $user, RelatedContact $relatedContact): Response
    {
        return $this->checkAccessToApplicationAndContact($user, $relatedContact->application, $relatedContact->contact, __FUNCTION__);
    }

    public function delete(User $user, RelatedContact $relatedContact): Response
    {
        return $this->checkAccessToApplicationAndContact($user, $relatedContact->application, $relatedContact->contact, __FUNCTION__);
    }

    /**
     * The user must be able to view the application and also be a part of the broker group that owns
     * the individual or business that we are relating to the application.
     */
    private function checkAccessToApplicationAndContact(User $user, Application $application, Individual|Organisation $contact, string $operation): Response
    {
        if (! $this->applicationPolicy->view($user, $application)) {
            return Response::deny(self::applicationError($operation));
        }

        return filled($user->defaultGroup) && $user->defaultGroup->id === $contact->owningBrokerGroup->id
            ? Response::allow()
            : Response::deny(self::contactError($operation));
    }
}
