export const IntegrationSettingsApplicationType = {
  ConsumerSecured: 'Consumer Secured',
  ConsumerUnsecured: 'Consumer Unsecured',
  CommercialSecured: 'Commercial Secured',
  CommercialUnsecured: 'Commercial Unsecured',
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
  { label: 'BNODIFI', value: 'nodifi' },
  { label: 'BDULMGAF', value: 'lmg' },
  { label: 'BPLAN', value: 'fast' },
  { label: 'BCAL', value: 'plan' },
  { label: 'BFAST', value: 'choice' },
  { label: 'BLMAL', value: 'byob' },
] as const;
