import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useGetLenderFlow = (application?: string, enabled: boolean = true) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Enablement.Data.Responses.LenderFlowData>({
    queryKey: ['applications', application, 'enablement', 'lender-flow'],
    queryFn: () => client.get(`applications/${application}/enablement/lender-flow`),
    enabled: !!application && enabled,
  });
};
