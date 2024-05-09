import { useHttpClientContext } from '@/providers';
import { WeightedAverageLeaseExpiryCalculatorFormSchemaType } from '@/schemas';
import { useMutation, useQueryClient } from '@tanstack/react-query';

export const useEditWeightedAverageLeaseExpiryCalculator = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({
      application,
      calculator,
      data,
    }: {
      application?: string;
      calculator: string;
      data?: WeightedAverageLeaseExpiryCalculatorFormSchemaType;
    }) =>
      client.patch(`applications/${application}/forms/calculators/${calculator}`, {
        ...data,
        parties: data?.input?.selectedBusiness ? [data?.input?.selectedBusiness] : [],
      }),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['useFeasibility'] });
      queryClient.invalidateQueries({ queryKey: ['getCalculators'] });
    },
  });
};
