import { usePaginated } from '@/hooks';

export const useGetOwnedReferralHubAgreements = (
  page: number = 1,
  rows: number = 10,
  options?: { useErrorBoundary: boolean }
) => {
  return usePaginated<App.ReferralHubs.Data.ReferralHubAgreementData>(
    'referral-hubs/owned/agreements',
    ['referral-hubs', 'owned', 'agreements', page, rows],
    page,
    rows,
    options
  );
};
