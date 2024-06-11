import { usePaginated } from '@/hooks';

export const useGetOwnedReferralHubAgreements = (page: number = 1, rows: number = 10) => {
  return usePaginated<App.ReferralHubs.Data.ReferralHubAgreementData>(
    'referral-hubs/owned/agreements',
    ['useGetOwnedReferralHubAgreements', page, rows],
    page,
    rows
  );
};
