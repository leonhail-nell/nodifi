import { clientApi } from '@nodifi/client-api';
import { TypeOfCrmDashboardEnumsIntroducerFilterType } from '@nodifi/types';
import { keepPreviousData, useQuery } from '@tanstack/react-query';

interface UseGetCrmDashboardDealOverviewProps {
  userIds?: string[];
  from?: string | null;
  to?: string | null;
  introducerType?: TypeOfCrmDashboardEnumsIntroducerFilterType;
  introducerGroupIds?: string[];
  groupByIntroducer?: boolean;
  enabled?: boolean;
}

export const useGetCrmDashboardDealOverview = ({
  userIds,
  from,
  to,
  introducerType,
  introducerGroupIds,
  groupByIntroducer,
  enabled = true,
}: UseGetCrmDashboardDealOverviewProps = {}) => {
  return useQuery<App.Crm.Dashboard.Data.Responses.DealOverviewData>({
    queryKey: [
      'crm-dashboard',
      'business',
      'deal-overview',
      userIds,
      from,
      to,
      introducerType,
      introducerGroupIds,
      groupByIntroducer,
    ],
    queryFn: () =>
      clientApi.get('crm-dashboard/business/deal-overview', {
        userIds,
        from,
        to,
        introducerType,
        introducerGroupIds,
        groupByIntroducer: groupByIntroducer ? 1 : 0,
      }),
    placeholderData: keepPreviousData,
    enabled: !!from && !!to && enabled,
  });
};
