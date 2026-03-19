import { clientApi } from '@nodifi/client-api';
import { keepPreviousData, useQuery } from '@tanstack/react-query';

interface UseGetCrmDashboardActiveDealsProps {
  userIds?: string[];
  introducerGroupIds?: string[];
  groupByIntroducer?: boolean;
}

export const useGetCrmDashboardActiveDeals = ({
  userIds,
  introducerGroupIds,
  groupByIntroducer,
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
  });
};
