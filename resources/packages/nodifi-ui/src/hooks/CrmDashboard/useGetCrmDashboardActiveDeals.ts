import { clientApi } from '@nodifi/client-api';
import { keepPreviousData, useQuery } from '@tanstack/react-query';

interface UseGetCrmDashboardActiveDealsProps {
  userIds?: string[];
}

export const useGetCrmDashboardActiveDeals = ({ userIds }: UseGetCrmDashboardActiveDealsProps = {}) => {
  return useQuery<App.Data.Charts.CategoricalData>({
    queryKey: ['crm-dashboard', 'business', 'active-deals', userIds],
    queryFn: () =>
      clientApi.get('crm-dashboard/business/active-deals', {
        userIds,
      }),
    placeholderData: keepPreviousData,
  });
};
