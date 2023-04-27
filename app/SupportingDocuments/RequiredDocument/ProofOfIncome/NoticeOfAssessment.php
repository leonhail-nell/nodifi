<?php

namespace App\SupportingDocuments\RequiredDocument\ProofOfIncome;

class NoticeOfAssessment extends IndividualTaxReturn
{
    public function key(): string
    {
        return 'proof_of_income.noticeOfAssessment';
    }
}
