import { clientApi } from '@nodifi/client-api';
import { keepPreviousData, useQuery } from '@tanstack/react-query';

interface UseGetCrmDashboardDealOverviewProps {
  userIds?: string[];
  from?: string | null;
  to?: string | null;
  enabled?: boolean;
}

export const useGetCrmDashboardDealOverview = ({
  userIds,
  from,
  to,
  enabled = true,
}: UseGetCrmDashboardDealOverviewProps = {}) => {
  return useQuery<App.Crm.Dashboard.Data.Responses.DealOverviewData>({
    queryKey: ['crm-dashboard', 'business', 'deal-overview', userIds, from, to],
    queryFn: () =>
      clientApi.get('crm-dashboard/business/deal-overview', {
        userIds,
        from,
        to,
      }),
    placeholderData: keepPreviousData,
    enabled: !!from && !!to && enabled,
  });
};
