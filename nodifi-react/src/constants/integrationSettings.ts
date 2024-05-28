export const IntegrationSettingsApplicationType = {
  ConsumerSecured: 'Consumer Secured',
  ConsumerUnsecured: 'Consumer Unsecured',
  CommercialSecured: 'Commercial Secured',
  CommercailUnsecured: 'Commercial Unsecured',
} as const;

export const IntegrationSettingsSecuredFields: string[] = [
  'client-id',
  'client-password',
  'user-id',
  'broker-id',
  'access-token',
  'company-id',
  'broker-code',
  'token-key',
  'merchant',
  'partner-id',
  'password',
  'subscription-key',
  'aggregator-id',
  'broker-id',
  'api-key',
  'partner-company-id',
] as const;

export const IntegrationSettingsAggregatorOptions = [
  { label: 'Nodifi', value: 'nodifi' },
  { label: 'LMG', value: 'lmg' },
  { label: 'Fast', value: 'fast' },
  { label: 'Plan', value: 'plan' },
  { label: 'Choice', value: 'choice' },
  { label: 'Loan Market', value: 'loanmarket' },
] as const;
