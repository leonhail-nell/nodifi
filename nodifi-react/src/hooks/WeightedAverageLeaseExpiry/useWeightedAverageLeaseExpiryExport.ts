import { type WeightedAverageLeaseExpiryFormSchemaType } from '@/components';
import { useHttpClientContext } from '@/providers';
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
