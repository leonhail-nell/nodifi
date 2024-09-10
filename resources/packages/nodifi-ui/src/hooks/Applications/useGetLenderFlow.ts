import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useGetLenderFlow = (application?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Enablement.Data.Responses.LenderFlowData>({
    queryKey: ['useGetLenderFlow', application],
    queryFn: () => client.get(`applications/${application}/enablement/lender-flow`),
    enabled: !!application,
  });
};
