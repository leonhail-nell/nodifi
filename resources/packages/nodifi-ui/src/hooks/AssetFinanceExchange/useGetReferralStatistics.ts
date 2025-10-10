import { clientApi } from '@nodifi/client-api';
import { buildPathWithFilterParameters } from '@nodifi/utils';
import { useQuery } from '@tanstack/react-query';
import { OverviewFiltersType } from '../../types';

export const useGetReferralStatistics = (filters?: OverviewFiltersType) => {
  return useQuery<App.PartnerPortal.Referrals.Data.Responses.TotalReferralsData>({
    queryKey: ['partner-portal', 'referrals', 'total', filters],
    queryFn: () => clientApi.get(buildPathWithFilterParameters('partner-portal/referrals/total', filters)),
  });
};
