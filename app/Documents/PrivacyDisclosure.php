<?php

declare(strict_types=1);

namespace App\Documents;

use App\Documents\DataTransferObjects\ACL;
use App\Documents\DataTransferObjects\Applicant;
use App\Documents\DataTransferObjects\CreditRepresentitive;
use App\Documents\Enums\Template;

class PrivacyDisclosure extends DocxDocument
{
    protected Template $template = Template::PrivacyDisclosure;

    public function __construct(
        public CreditRepresentitive $broker,
        public ACL $acl,
        public Applicant $applicant
    ) {
    }

    public function data(): array
    {
        return [
            'acl.entityName' => $this->acl->entityName,
            'acl.address' => $this->acl->address,
            'acl.email' => $this->acl->email,
            'acl.number' => $this->acl->number,
            'acl.abn' => $this->acl->abn,
            'broker.name' => $this->broker->name,
            'broker.entityName' => $this->broker->entityName,
            'broker.address' => $this->broker->address,
            'broker.phone' => $this->broker->phone,
            'broker.number' => $this->broker->number,
            'broker.abn' => $this->broker->abn,
            'customer.name' => $this->applicant->name,
            'sign.date' => '[[d|1]]',
            'sign.signature' => '[[s|1]]',
        ];
    }
}
