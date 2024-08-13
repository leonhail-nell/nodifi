import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useEnablementIndividualDetails = (
  guid: string,
  options: { useErrorBoundary?: boolean; enabled?: boolean } = { enabled: true }
) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Enablement.Data.IndividualDetailsData[]>({
    queryKey: ['useEnablementIndividualDetails', guid],
    queryFn: () => client.get(`applications/${guid}/enablement/individual-details`),
    ...options,
    refetchInterval: 20000,
  });
};
