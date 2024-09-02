import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useIndividualDetails = (
  application?: string,
  options: { useErrorBoundary?: boolean; enabled?: boolean } = { enabled: true }
) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Enablement.Data.IndividualDetailsData[]>({
    queryKey: ['useEnablementIndividualDetails', application],
    queryFn: () => client.get(`applications/${application}/enablement/individual-details`),
    ...options,
    refetchInterval: 20000,
    enabled: !!application,
  });
};
