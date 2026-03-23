import { clientApi } from '@nodifi/client-api';
import { keepPreviousData, useQuery } from '@tanstack/react-query';

export const useGetPipelineSettlementsExpanded = ({
  lastMonth,
  brokers,
}: {
  lastMonth?: boolean;
  brokers?: App.Data.UserListData[];
}) => {
  const brokerIds = brokers?.map((broker) => broker.id);

  return useQuery<App.Crm.Dashboard.Data.Responses.PipelineExpandedData>({
    queryKey: ['crm-dashboard', 'business', 'pipeline', 'settlements', 'expanded', { lastMonth, brokerIds }],
    queryFn: () =>
      clientApi.get('crm-dashboard/business/pipeline/settlements/expanded', {
        ...(lastMonth ? { lastMonth: lastMonth ? 1 : 0 } : {}),
        userIds: brokerIds,
      }),
    placeholderData: keepPreviousData,
  });
};
