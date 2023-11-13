<?php

declare(strict_types=1);

namespace App\Documents\Enums;

enum Template: string
{
    case PrivacyDisclosure = 'Privacy Disclosure and Consent.docx';

    case CreditGuideAndQuote = 'Credit Guide and Quote.docx';

    case CreditProposalDisclosureDocument = 'Credit Proposal Disclosure.docx';

    public function template(): string
    {
        return resource_path("document_templates/{$this->value}");
    }
}
