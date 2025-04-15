import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

interface DeleteCalculatorParams {
  application?: string;
  calculator?: string;
}

export const useDeleteCalculator = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useDeleteCalculator'],
    mutationFn: ({ application, calculator }: DeleteCalculatorParams) =>
      client.delete(`applications/${application}/forms/calculators/${calculator}`),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({
        queryKey: ['applications', application, 'forms', 'feasibility'],
      });
    },
  });
};
