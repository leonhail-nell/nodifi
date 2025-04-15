import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

export const useGetServicingDetails = (application?: string, options?: { useErrorBoundary: boolean }) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Enablement.Data.Responses.ServicingDetailsData>({
    queryKey: ['applications', application, 'enablement', 'servicing-details'],
    queryFn: () => client.get(`applications/${application}/enablement/servicing-details`),
    enabled: !!application,
    ...options,
  });
};
