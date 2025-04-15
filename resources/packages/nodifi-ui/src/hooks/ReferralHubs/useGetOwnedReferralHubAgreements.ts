import { usePaginated } from '../usePaginated';

export const useGetOwnedReferralHubAgreements = (
  page: number = 1,
  rows: number = 10,
  searchTerm: string = '',
  options?: { useErrorBoundary: boolean }
) => {
  return usePaginated<App.ReferralHubs.Data.ReferralHubAgreementData>(
    `referral-hubs/owned/agreements?filter=${searchTerm}`,
    ['referral-hubs', 'owned', 'agreements', page, rows, searchTerm],
    page,
    rows,
    options
  );
};
