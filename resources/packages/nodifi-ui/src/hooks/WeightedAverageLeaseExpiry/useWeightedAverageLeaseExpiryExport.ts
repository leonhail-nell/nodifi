import { useHttpClientContext } from '@/providers';
import { type WeightedAverageLeaseExpiryFormSchemaType } from '@/schemas';
import { useMutation } from '@tanstack/react-query';

export const useWeightedAverageLeaseExpiryExport = () => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationKey: ['useWeightedAverageLeaseExpiryExport'],
    mutationFn: (formData: WeightedAverageLeaseExpiryFormSchemaType) =>
      client.post<string, WeightedAverageLeaseExpiryFormSchemaType>(
        `calculators/weighted-average-lease-expiry/download`,
        formData,
        {
          responseType: 'blob',
        }
      ),
  });
};
