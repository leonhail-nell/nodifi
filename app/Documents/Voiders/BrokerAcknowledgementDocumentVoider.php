<?php

declare(strict_types=1);

namespace App\Documents\Voiders;

use App\Documents\Concerns\ShouldVoidIfHasReasons;
use App\Documents\Contracts\CanVoidDocument;
use App\Documents\Exceptions\DocumentVoiderException;
use App\Models\Application\Application;
use Illuminate\Support\Collection;

final readonly class BrokerAcknowledgementDocumentVoider implements CanVoidDocument
{
    use ShouldVoidIfHasReasons;

    private function __construct(private Application $application) {}

    public static function forApplication(Application $application): self
    {
        return new self($application);
    }

    public function reasons(): Collection
    {
        if ($this->application->brokerAcknowledgements->filter(fn ($acknowledgement) => $acknowledgement->isCurrent())->isEmpty()
        ) {
            return collect();
        }

        return collect()
            ->merge($this->voidReasonsForLoanAndBusiness())
            ->merge($this->voidReasonsForPeople());
    }

    public function void(): void
    {
        throw_if(
            $this->shouldVoid() === false,
            DocumentVoiderException::noReasonToVoid($this->document())
        );

        throw_if(
            ! $this->application->brokerAcknowledgements->isNotEmpty(),
            DocumentVoiderException::documentRecordDoesNotExist($this->document())
        );

        $people = $this->personsWithChanges();

        if ($people->isEmpty()) {
            $this->application->brokerAcknowledgements->map(fn ($acknowledgement) => $acknowledgement->void());
        }

        if ($people->isNotEmpty()) {
            $people->each(fn ($person) => $person->brokerAcknowledgement->void());
        }
    }

    public function document(): string
    {
        return 'Broker Acknowledgement';
    }

    private function voidReasonsForLoanAndBusiness(): Collection
    {
        $loan = $this->application->loan;
        $primaryBusiness = $this->application->primaryBusiness();
        $brokerAcknowledgement = $this->application->brokerAcknowledgements->filter(fn ($acknowledgement) => $acknowledgement->isCurrent())->first();

        $reasons = collect();

        if ($loan?->actualLender?->name !== $brokerAcknowledgement?->lender) {
            $reasons->add(VoidReason::fieldDifference('Lender', $loan?->actualLender?->name, $brokerAcknowledgement?->lender));
        }

        if ($primaryBusiness?->name !== $brokerAcknowledgement?->business_name) {
            $reasons->add(VoidReason::fieldDifference('Business Name', $primaryBusiness?->name, $brokerAcknowledgement?->business_name));
        }

        return $reasons;
    }

    private function voidReasonsForPeople(): Collection
    {
        $reasons = collect();

        $this->personsWithChanges()->each(function ($person) use ($reasons) {
            $brokerAcknowledgement = $person?->brokerAcknowledgement;

            if ($person->first_name !== $brokerAcknowledgement->first_name) {
                $reasons->add(VoidReason::fieldDifference('First name', $person?->first_name, $brokerAcknowledgement->first_name));
            }

            if ($person->last_name !== $brokerAcknowledgement->last_name) {
                $reasons->add(VoidReason::fieldDifference('Last name', $person?->last_name, $brokerAcknowledgement->last_name));
            }

            if ($person->mobile_phone !== $brokerAcknowledgement->phone) {
                $reasons->add(VoidReason::fieldDifference('Phone', $person?->mobile_phone, $brokerAcknowledgement->phone));
            }

            if ($person->email !== $brokerAcknowledgement->email) {
                $reasons->add(VoidReason::fieldDifference('Email', $person?->email, $brokerAcknowledgement->email));
            }
        });

        return $reasons;
    }

    private function personsWithChanges(): Collection
    {
        $brokerAcknowledgements = $this->application->brokerAcknowledgements->filter(fn ($acknowledgement) => $acknowledgement->isCurrent());
        $personsWithChanges = collect();

        $brokerAcknowledgements->each(function ($brokerAcknowledgement) use ($personsWithChanges) {
            $person = $brokerAcknowledgement->application?->people->find($brokerAcknowledgement->person_id);

            if ($person && ($person->first_name !== $brokerAcknowledgement->first_name ||
                $person->last_name !== $brokerAcknowledgement->last_name ||
                $person->mobile_phone !== $brokerAcknowledgement->phone ||
                $person->email !== $brokerAcknowledgement->email)) {
                $personsWithChanges->add($person);
            }
        });

        return $personsWithChanges;
    }
}
