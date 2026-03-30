import { clientApi } from '@nodifi/client-api';
import { TypeOfCrmDashboardEnumsIntroducerFilterType } from '@nodifi/types';
import { keepPreviousData, useQuery } from '@tanstack/react-query';

interface UseGetCrmDashboardActiveDealsProps {
  userIds?: string[];
  introducerType?: TypeOfCrmDashboardEnumsIntroducerFilterType;
  introducerGroupIds?: string[];
  groupByIntroducer?: boolean;
  enabled?: boolean;
}

export const useGetCrmDashboardActiveDeals = ({
  userIds,
  introducerType,
  introducerGroupIds,
  groupByIntroducer,
  enabled = true,
}: UseGetCrmDashboardActiveDealsProps = {}) => {
  return useQuery<App.Data.Charts.CategoricalData>({
    queryKey: [
      'crm-dashboard',
      'business',
      'active-deals',
      userIds,
      introducerType,
      introducerGroupIds,
      groupByIntroducer,
    ],
    queryFn: () =>
      clientApi.get('crm-dashboard/business/active-deals', {
        userIds,
        introducerType,
        introducerGroupIds,
        groupByIntroducer: groupByIntroducer ? 1 : 0,
      }),
    placeholderData: keepPreviousData,
    enabled,
  });
};
