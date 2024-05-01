import { type WeightedAverageLeaseExpiryFormSchemaType } from '@/components';
import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useWeightedAverageLeaseExpiry = (data?: { input: WeightedAverageLeaseExpiryFormSchemaType }) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Calculators.WALE.Data.Output>({
    queryKey: ['useWeightedAverageLeaseExpiry', data?.input],
    queryFn: () => client.post('calculators/weighted-average-lease-expiry', data?.input),
    keepPreviousData: true,
    enabled: !!data?.input?.name,
  });
};
