import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../providers';

export const useIndividualDetails = (
  application?: string,
  enabled?: boolean,
  options?: { useErrorBoundary?: boolean }
) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Enablement.Data.IndividualDetailsData[]>({
    queryKey: ['applications', application, 'enablement', 'individual-details'],
    queryFn: () => client.get(`applications/${application}/enablement/individual-details`),
    refetchInterval: 20000,
    enabled: !!application && !!enabled,
    ...options,
  });
};
