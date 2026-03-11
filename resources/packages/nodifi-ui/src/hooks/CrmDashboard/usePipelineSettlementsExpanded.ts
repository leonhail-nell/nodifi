import { clientApi } from '@nodifi/client-api';
import { keepPreviousData, useQuery } from '@tanstack/react-query';

export const usePipelineSettlementsExpanded = ({
  lastMonth,
  brokers,
}: {
  lastMonth?: boolean;
  brokers?: App.Data.UserListData[];
}) => {
  const brokerIds = brokers?.map((broker) => broker.id);

  return useQuery<App.Crm.Dashboard.Data.Responses.PipelineSettlementsExpandedData>({
    queryKey: ['crm-dashboard', 'broker', 'pipeline', 'settlements', 'expanded', { lastMonth, brokerIds }],
    queryFn: () =>
      clientApi.get('crm-dashboard/broker/pipeline/settlements/expanded', {
        ...(lastMonth ? { lastMonth: lastMonth ? 1 : 0 } : {}),
        userIds: brokerIds,
      }),
    placeholderData: keepPreviousData,
  });
};
