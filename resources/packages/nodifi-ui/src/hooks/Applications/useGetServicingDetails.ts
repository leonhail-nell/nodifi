import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useGetServicingDetails = (application?: string, options?: { useErrorBoundary: boolean }) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Enablement.Data.Responses.ServicingDetailsData>({
    queryKey: ['applications', application, 'enablement', 'servicing-details'],
    queryFn: () => client.get(`applications/${application}/enablement/servicing-details`),
    enabled: !!application,
    ...options,
  });
};
