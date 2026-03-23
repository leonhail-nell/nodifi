import { clientApi } from '@nodifi/client-api';
import { keepPreviousData, useQuery } from '@tanstack/react-query';

interface UseGetCrmDashboardActiveDealsProps {
  userIds?: string[];
  introducerGroupIds?: string[];
  groupByIntroducer?: boolean;
  enabled?: boolean;
}

export const useGetCrmDashboardActiveDeals = ({
  userIds,
  introducerGroupIds,
  groupByIntroducer,
  enabled = true,
}: UseGetCrmDashboardActiveDealsProps = {}) => {
  return useQuery<App.Data.Charts.CategoricalData>({
    queryKey: ['crm-dashboard', 'business', 'active-deals', userIds, introducerGroupIds, groupByIntroducer],
    queryFn: () =>
      clientApi.get('crm-dashboard/business/active-deals', {
        userIds,
        introducerGroupIds,
        groupByIntroducer: groupByIntroducer ? 1 : 0,
      }),
    placeholderData: keepPreviousData,
    enabled,
  });
};
