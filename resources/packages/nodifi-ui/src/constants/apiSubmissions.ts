export const SubmissionAcknowledgementsOptions = {
  privacyDisclosure: 'privacy-disclosure-statements',
  privacyDisclosureAndCreditGuide: 'privacy-disclosure-and-credit-guide-and-quote',
  cpd: 'cpd',
  bid: 'bid',
} as const;

export type TypeOfSubmissionAcknowledgementsOptionsTypes =
  (typeof SubmissionAcknowledgementsOptions)[keyof typeof SubmissionAcknowledgementsOptions];

export type KeyOfSubmissionAcknowledgementsOptions = keyof typeof SubmissionAcknowledgementsOptions;
