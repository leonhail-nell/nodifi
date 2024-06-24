import { useHttpClientContext } from '@/providers';
import { WeightedAverageLeaseExpiryCalculatorFormSchemaType } from '@/schemas';
import { useMutation, useQueryClient } from '@tanstack/react-query';

export const useCreateWeightedAverageLeaseExpiryCalculator = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({
      application,
      data,
    }: {
      application?: string;
      data?: WeightedAverageLeaseExpiryCalculatorFormSchemaType;
    }) =>
      client.post(`applications/${application}/forms/calculators`, {
        ...data,
        parties: data?.input?.selectedBusiness ? [data?.input?.selectedBusiness] : [],
      }),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['useFeasibility'] });
      queryClient.invalidateQueries({ queryKey: ['getCalculators'] });
    },
  });
};
