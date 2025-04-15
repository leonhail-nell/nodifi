import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';
import { OverviewFiltersType } from '../../types';
import { buildPathWithFilterParameters } from '../../utils';

export const useGetReferralStatistics = (filters?: OverviewFiltersType) => {
  const { client } = useHttpClientContext();

  return useQuery<App.PartnerPortal.Referrals.Data.Responses.TotalReferralsData>({
    queryKey: ['partner-portal', 'referrals', 'total', filters],
    queryFn: () => client.get(buildPathWithFilterParameters('partner-portal/referrals/total', filters)),
  });
};
