import { clientApi } from '@nodifi/client-api';
import { keepPreviousData, useQuery } from '@tanstack/react-query';

export const useGetPipelineSettlementAggregates = ({
  lastMonth,
  brokers,
  enabled = true,
}: {
  lastMonth?: boolean;
  brokers?: App.Data.UserListData[];
  enabled?: boolean;
}) => {
  const brokerIds = brokers?.map((broker) => broker.id);

  return useQuery<App.Crm.Dashboard.Data.Responses.PipelineAggregatedRowData[]>({
    queryKey: ['crm-dashboard', 'business', 'pipeline', 'settlements', { lastMonth, brokerIds }],
    queryFn: () =>
      clientApi.get('crm-dashboard/business/pipeline/settlements', {
        ...(lastMonth ? { lastMonth: 1 } : {}),
        userIds: brokerIds,
      }),
    placeholderData: keepPreviousData,
    enabled,
  });
};
