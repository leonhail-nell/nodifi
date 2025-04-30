import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetServicingDetails = (application?: string, options?: { useErrorBoundary: boolean }) => {
  return useQuery<App.Enablement.Data.Responses.ServicingDetailsData>({
    queryKey: ['applications', application, 'enablement', 'servicing-details'],
    queryFn: () => clientApi.get(`applications/${application}/enablement/servicing-details`),
    enabled: !!application,
    ...options,
  });
};
