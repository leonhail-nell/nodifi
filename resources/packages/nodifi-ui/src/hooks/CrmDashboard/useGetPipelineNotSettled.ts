import { clientApi } from '@nodifi/client-api';
import { keepPreviousData, useQuery } from '@tanstack/react-query';

export const useGetPipelineNotSettled = ({ lastMonth, enabled = true }: { lastMonth?: boolean; enabled?: boolean }) => {
  return useQuery<App.Crm.Dashboard.Data.Responses.PipelineRowData[]>({
    queryKey: ['crm-dashboard', 'broker', 'pipeline', 'not-settled', { lastMonth }],
    queryFn: () =>
      clientApi.get('crm-dashboard/broker/pipeline/not-settled', {
        ...(lastMonth ? { lastMonth: 1 } : {}),
      }),
    placeholderData: keepPreviousData,
    enabled,
  });
};
