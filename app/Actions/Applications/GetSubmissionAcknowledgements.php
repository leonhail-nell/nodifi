<?php

declare(strict_types=1);

namespace App\Actions\Applications;

use App\Enablement\Data\TermData;
use App\Enablement\Enums\IndividualDetailsStatus;
use App\Models\Application\Application;
use App\Models\Application\Term;
use App\Models\Application\TermGroup;
use RuntimeException;

final readonly class GetSubmissionAcknowledgements
{
    public function __invoke(Application $application)
    {
        $termGroup = TermGroup::where('slug', 'submission-acknowledgements')->first();

        $acknowledgements = collect();

        throw_if(is_null($termGroup?->terms),
            new RuntimeException('Submission acknowledgements term group not found')
        );

        if ($application->isCommercial()) {
            if (! $this->privacySignedByCommercialEntities($application)) {
                $acknowledgements = $termGroup->terms->filter(fn (Term $term) => $term->slug === 'privacy-disclosure-statements')->values();
            }

            return TermData::collection($acknowledgements);
        }

        $entities = collect([$application->primaryApplicant()])->mergeWhen(! is_null($application->secondaryPerson()), [$application->secondaryPerson()]);

        $acknowledgements = $termGroup->terms->filter(function (Term $term) use ($application, $entities) {
            return match ($term->slug) {
                'privacy-disclosure-and-credit-guide-and-quote' => ! $entities->contains(fn ($entity) => $entity->privacyDisclosureStatus === IndividualDetailsStatus::Signed),
                'cpd' => $application->requiresCpdd() && ! $entities->contains(fn ($entity) => $entity->factFindStatus === IndividualDetailsStatus::Sent),
                'bid' => $application->requiresBid() && $application->bid_status === IndividualDetailsStatus::NotSent,
                default => false
            };
        })->values();

        return TermData::collection($acknowledgements);
    }

    private function privacySignedByCommercialEntities(Application $application): bool
    {
        $business = $application->primaryBusiness();

        return collect([$business?->directors, $business?->partners, $business?->trustees])->flatten()->every(fn ($entity) => $entity?->child?->privacyDisclosure?->isSigned());
    }
}
