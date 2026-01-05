import { clientApi } from '@nodifi/client-api';
import { keepPreviousData, useQuery } from '@tanstack/react-query';
import { type WeightedAverageLeaseExpiryFormSchemaType } from '../../schemas';

export const useWeightedAverageLeaseExpiry = (data?: { input: WeightedAverageLeaseExpiryFormSchemaType }) => {
  return useQuery<App.Calculators.WALE.Data.Output>({
    queryKey: ['calculators', 'weighted-average-lease-expiry', data],
    queryFn: () => clientApi.post('calculators/weighted-average-lease-expiry', data?.input),
    placeholderData: keepPreviousData,
  });
};
