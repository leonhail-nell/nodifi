<?php

declare(strict_types=1);

namespace App\Documents;

use App\Documents\DataTransferObjects\ACL;
use App\Documents\DataTransferObjects\Applicant;
use App\Documents\DataTransferObjects\CreditRepresentitive;
use App\Documents\DataTransferObjects\IDR;
use App\Documents\Enums\Template;

class CreditGuideAndQuote extends DocxDocument
{
    protected Template $template = Template::CreditGuideAndQuote;

    public function __construct(
        public CreditRepresentitive $broker,
        public ACL $acl,
        public Applicant $applicant,
        public IDR $idr
    ) {
    }

    public function data(): array
    {
        return [
            'acl.entityName' => $this->acl->entityName,
            'acl.address' => $this->acl->address,
            'acl.phone' => $this->acl->phone,
            'acl.email' => $this->acl->email,
            'acl.number' => $this->acl->entityName,
            'idr.address' => $this->idr->address,
            'idr.email' => $this->idr->email,
            'idr.phone' => $this->idr->phone,
            'acl.lender1' => $this->acl->top6->lender1->name,
            'acl.lender2' => $this->acl->top6->lender2->name,
            'acl.lender3' => $this->acl->top6->lender3->name,
            'acl.lender4' => $this->acl->top6->lender4->name,
            'acl.lender5' => $this->acl->top6->lender5->name,
            'acl.lender6' => $this->acl->top6->lender6->name,
            'broker.name' => $this->broker->name,
            'broker.abn' => $this->broker->abn,
            'broker.address' => $this->broker->address,
            'broker.phone' => $this->broker->phone,
            'broker.number' => $this->broker->number,
            'broker.lender1' => $this->broker->top6->lender1->name,
            'broker.lender2' => $this->broker->top6->lender2->name,
            'broker.lender3' => $this->broker->top6->lender3->name,
            'broker.lender4' => $this->broker->top6->lender4->name,
            'broker.lender5' => $this->broker->top6->lender5->name,
            'broker.lender6' => $this->broker->top6->lender6->name,
            'customer.name' => $this->applicant->name,

        ];
    }
}
