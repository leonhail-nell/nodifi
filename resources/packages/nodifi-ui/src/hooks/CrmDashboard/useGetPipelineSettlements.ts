import { clientApi } from '@nodifi/client-api';
import { keepPreviousData, useQuery } from '@tanstack/react-query';

export const useGetPipelineSettlements = ({
  lastMonth,
  enabled = true,
}: {
  lastMonth?: boolean;
  enabled?: boolean;
}) => {
  return useQuery<App.Crm.Dashboard.Data.Responses.PipelineRowData[]>({
    queryKey: ['crm-dashboard', 'broker', 'pipeline', 'settlements', { lastMonth }],
    queryFn: () =>
      clientApi.get('crm-dashboard/broker/pipeline/settlements', {
        ...(lastMonth ? { lastMonth: 1 } : {}),
      }),
    placeholderData: keepPreviousData,
    enabled,
  });
};
