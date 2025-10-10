import { buildPathWithFilterParameters } from '@nodifi/utils';
import { DashboardFiltersType } from '../../types';
import { usePaginated } from '../usePaginated';

export const usePaginatedReferrals = (
  page: number = 1,
  rows: number = 10,
  filters?: DashboardFiltersType,
  searchTerm?: string
) => {
  return usePaginated<App.PartnerPortal.Referrals.Data.Responses.ReferralData>(
    buildPathWithFilterParameters('partner-portal/referrals', filters, searchTerm),
    ['partner-portal', 'referrals', page, rows, filters, searchTerm],
    page + 1,
    rows
  );
};
