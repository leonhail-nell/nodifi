<?php

declare(strict_types=1);

namespace App\Exceptions;

use App\Models\Application\Application;
use App\Models\Application\Contracts\FamResource;
use App\Models\Model;
use Exception;

final class ApplicationException extends Exception
{
    public static function cannotArchiveScenario(Application $application): self
    {
        return new self(sprintf('Cannot archive application %s as it is a scenario.', $application->guid), 1);
    }

    public static function alreadyArchived(Application $application): self
    {
        return new self(sprintf('Cannot archive application %s as it is already archived.', $application->guid), 2);
    }

    public static function cannotUnarchiveScenario(Application $application): self
    {
        return new self(sprintf('Cannot unarchive application %s as it is not archived.', $application->guid), 3);
    }

    public static function notArchived(Application $application): self
    {
        return new self(sprintf('Application %s is not archived.', $application->guid), 4);
    }

    public static function cannotFindFlowStatus(Application $application): self
    {
        return new self(sprintf('Cannot find flow status for application %s.', $application->guid), 5);
    }

    public static function noAssisterSubmission(Application $application): self
    {
        return new self(sprintf('An assister submission is required for application %s.', $application->guid), 6);
    }

    public static function personNotAssociated(Application $application): self
    {
        return new self(sprintf('A person not belonging to application %s cannot be updated.', $application->guid), 7);
    }

    public static function businessNotAssociated(Application $application): self
    {
        return new self(sprintf('A business not belonging to application %s cannot be updated.', $application->guid), 8);
    }

    public static function referenceNotAssociated(Application $application): self
    {
        return new self(sprintf('A reference not belonging to application %s cannot be updated.', $application->guid), 9);
    }

    public static function noApplication(Model&FamResource $model): self
    {
        return new self(sprintf(
            'Model `%s` `%s` is not associated with an application.',
            $model::class,
            (string) $model->getKey(),
        ), 10);
    }

    public static function noPrimaryApplicant(Application $application): self
    {
        return new self(sprintf(
            'Application `%s` does not have a primary applicant.',
            (string) $application->getKey(),
        ), 11);
    }

    public static function hasNoLoan(Application $application): self
    {
        return new self(sprintf(
            'Application `%s` does not have an attached loan.',
            (string) $application->getKey(),
        ), 12);
    }

    public static function hasNoLead(Application $application): self
    {
        return new self(sprintf(
            'Application `%s` does not have an attached lead.',
            (string) $application->getKey(),
        ), 13);
    }

    public static function hasNoGroup(Application $application): self
    {
        return new self(sprintf(
            'Application `%s` does not have an attached group.',
            (string) $application->getKey(),
        ), 14);
    }
}
