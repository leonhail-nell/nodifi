export const availabilityTypes = {
  open: 'Open',
  closed: 'Closed',
} as const;

export const referralHubAvailabilityOptions = [
  { label: 'Open - Available for referrals', value: availabilityTypes.open },
  { label: 'Closed - Do not receive new referrals', value: availabilityTypes.closed },
];
