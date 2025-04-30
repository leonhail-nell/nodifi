import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetLenderFlow = (application?: string, enabled: boolean = true) => {
  return useQuery<App.Enablement.Data.Responses.LenderFlowData>({
    queryKey: ['applications', application, 'enablement', 'lender-flow'],
    queryFn: () => clientApi.get(`applications/${application}/enablement/lender-flow`),
    enabled: !!application && enabled,
  });
};
