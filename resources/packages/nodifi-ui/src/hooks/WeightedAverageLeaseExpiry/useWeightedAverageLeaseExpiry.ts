import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';
import { type WeightedAverageLeaseExpiryFormSchemaType } from '../../schemas';

export const useWeightedAverageLeaseExpiry = (data?: { input: WeightedAverageLeaseExpiryFormSchemaType }) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Calculators.WALE.Data.Output>({
    queryKey: ['calculators', 'weighted-average-lease-expiry', data],
    queryFn: () => client.post('calculators/weighted-average-lease-expiry', data?.input),
    keepPreviousData: true,
  });
};
