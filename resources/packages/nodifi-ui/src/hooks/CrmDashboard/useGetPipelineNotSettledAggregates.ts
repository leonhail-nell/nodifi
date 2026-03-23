import { clientApi } from '@nodifi/client-api';
import { keepPreviousData, useQuery } from '@tanstack/react-query';

export const useGetPipelineNotSettledAggregates = ({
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
    queryKey: ['crm-dashboard', 'business', 'pipeline', 'not-settled', { lastMonth, brokerIds }],
    queryFn: () =>
      clientApi.get('crm-dashboard/business/pipeline/not-settled', {
        ...(lastMonth ? { lastMonth: 1 } : {}),
        userIds: brokerIds,
      }),
    placeholderData: keepPreviousData,
    enabled,
  });
};
