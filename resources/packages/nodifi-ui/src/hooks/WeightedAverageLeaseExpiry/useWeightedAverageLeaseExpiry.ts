import { useHttpClientContext } from '@/providers';
import { type WeightedAverageLeaseExpiryFormSchemaType } from '@/schemas';
import { useQuery } from '@tanstack/react-query';

export const useWeightedAverageLeaseExpiry = (data?: { input: WeightedAverageLeaseExpiryFormSchemaType }) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Calculators.WALE.Data.Output>({
    queryKey: ['calculators', 'weighted-average-lease-expiry', data],
    queryFn: () => client.post('calculators/weighted-average-lease-expiry', data?.input),
    keepPreviousData: true,
  });
};
