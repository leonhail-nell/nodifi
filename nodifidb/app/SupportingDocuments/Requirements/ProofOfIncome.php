<?php

declare(strict_types=1);

namespace App\SupportingDocuments\Requirements;

use App\SupportingDocuments\RequiredDocument\ProofOfIncome\CertifiedTrustDeed;
use App\SupportingDocuments\RequiredDocument\ProofOfIncome\IndividualTaxReturn;
use App\SupportingDocuments\RequiredDocument\ProofOfIncome\NoticeOfAssessment;
use App\SupportingDocuments\RequiredDocument\ProofOfIncome\PaygPayslip;
use App\SupportingDocuments\RequiredDocument\ProofOfIncome\RentalIncome;
use App\SupportingDocuments\Requirement;
use Illuminate\Support\Collection;

class ProofOfIncome extends Requirement
{
    public function requirements(): Collection
    {
        return collect()
            ->mergeWhen(($document = PaygPayslip::make($this->person))->isRequired(), $document)
            ->mergeWhen(($document = RentalIncome::make($this->person))->isRequired(), $document)
            ->mergeWhen(($document = IndividualTaxReturn::make($this->person))->isRequired(), $document)
            ->mergeWhen(($document = NoticeOfAssessment::make($this->person))->isRequired(), $document)
            ->mergeWhen(($document = CertifiedTrustDeed::make($this->person, $this->primaryPerson))->isRequired(), $document);
    }
}
