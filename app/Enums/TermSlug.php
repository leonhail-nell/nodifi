<?php

declare(strict_types=1);

namespace App\Enums;

enum TermSlug: string
{
    case B2cSummaryAccuracy001 = 'b2c-summary-accuracy-001';

    case B2cSummaryAccuracy002 = 'b2c-summary-accuracy-002';

    case B2cSummaryEquifax001 = 'b2c-summary-equifax-001';

    case B2cSummaryEquifax002 = 'b2c-summary-equifax-002';

    case Bid = 'bid';

    case BidDocumentManuallySigned = 'bid-document-manually-signed';

    case Cpd = 'cpd';

    case DocumentCollection = 'document-collection-terms-of-use-and-privacy-policy';

    case NowAccess001 = 'now-access-001';

    case NowAccess002 = 'now-access-002';

    case NowAccuracy001 = 'now-accuracy-001';

    case NowAccuracy002 = 'now-accuracy-002';

    case NowDiscretionaryExpenses001 = 'now-discretionary-expenses-001';

    case NowDiscretionaryExpenses002 = 'now-discretionary-expenses-002';

    case NowElectronicCommunication001 = 'now-electronic-communication-001';

    case NowElectronicCommunication002 = 'now-electronic-communication-002';

    case NowEquifaxVerificationExchange001 = 'now-equifax-verification-exchange-001';

    case NowEquifaxVerificationExchange002 = 'now-equifax-verification-exchange-002';

    case NowPrivacy001 = 'now-privacy-001';

    case NowPrivacy002 = 'now-privacy-002';

    case PepperBrokerDeclaration001 = 'pepper-broker-declaration-001';

    case PepperPrivacy001 = 'pepper-privacy-001';

    case PlentiBalloon001 = 'plenti-balloon-001';

    case PlentiCreditGuide001 = 'plenti-credit-guide-001';

    case PlentiCreditReporting001 = 'plenti-credit-reporting-001';

    case PlentiPrivacy001 = 'plenti-privacy-001';

    case PortalTermsOfUseAndPrivacyPolicy = 'portal-terms-of-use-and-privacy-policy';

    case PrivacyAndCreditGuideQuoteManuallySigned = 'privacy-and-credit-guide-quote-manually-signed';

    case PrivacyDisclosureAndCreditGuideAndQuote = 'privacy-disclosure-and-credit-guide-and-quote';

    case PrivacyDisclosureStatements = 'privacy-disclosure-statements';

    case PrivacyManuallySigned = 'privacy-manually-signed';

    case SocietyCreditCheck001 = 'society-credit-check-001';

    case SocietyPrivacyDisclosure001 = 'society-privacy-disclosure-001';

    case Test1 = 'test-1';

    case Test2 = 'test-2';

    case Test3 = 'test-3';

    case WisrAccessSeeker001 = 'wisr-access-seeker-001';

    case WisrAcknowledgeWisrCriteria001 = 'wisr-acknowledge-wisr-criteria-001';

    case WisrElectronicCommunication001 = 'wisr-electronic-communication-001';

    case WisrHardCreditEnquiry001 = 'wisr-hard-credit-enquiry-001';

    case WisrIdentityCheck001 = 'wisr-identity-check-001';

    case WisrLegalAuthority001 = 'wisr-legal-authority-001';

    case WisrMeetsEligibility001 = 'wisr-meets-eligibility-001';

    case WisrPrivacyConsent001 = 'wisr-privacy-consent-001';
}
