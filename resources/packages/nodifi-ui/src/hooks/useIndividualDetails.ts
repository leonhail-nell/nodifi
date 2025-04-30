import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useIndividualDetails = (
  application?: string,
  enabled?: boolean,
  options?: { useErrorBoundary?: boolean }
) => {
  return useQuery<App.Enablement.Data.IndividualDetailsData[]>({
    queryKey: ['applications', application, 'enablement', 'individual-details'],
    queryFn: () => clientApi.get(`applications/${application}/enablement/individual-details`),
    refetchInterval: 20000,
    enabled: !!application && !!enabled,
    ...options,
  });
};
