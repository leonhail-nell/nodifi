<?php

declare(strict_types=1);

namespace App\Documents\Document;

enum Template: string
{
    case PrivacyDisclosure = '1.1 Blank - Privacy Disclosure Statement - 20230524.docx';

    case CreditGuideAndQuote = '1.2 Blank - Credit Guide and Quote - 20230524.docx';

    case CreditProposalDisclosureDocument = '1.3.1 Blank - Credit Proposal Disclosure Document - 20230524.docx';

    public function template(): string
    {
        return resource_path("document_templates/{$this->value}");
    }
}
