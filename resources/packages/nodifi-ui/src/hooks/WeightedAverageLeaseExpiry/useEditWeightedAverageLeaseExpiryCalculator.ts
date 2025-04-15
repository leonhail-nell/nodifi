import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';
import { WeightedAverageLeaseExpiryCalculatorFormSchemaType } from '../../schemas';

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
    onSuccess: (_, { application }) => {
      queryClient.resetQueries({ queryKey: ['applications', application] });
    },
  });
};
