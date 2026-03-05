import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const usePipelineSettlementsExpanded = (lastMonth: boolean) => {
  return useQuery<App.Crm.Dashboard.Data.Responses.PipelineSettlementsExpandedData>({
    queryKey: ['crm-dashboard', 'broker', 'pipeline', 'settlements', 'expanded', { lastMonth }],
    queryFn: () => clientApi.get('crm-dashboard/broker/pipeline/settlements/expanded'),
  });
};
