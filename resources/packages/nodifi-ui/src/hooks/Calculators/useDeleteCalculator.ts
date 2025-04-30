import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface DeleteCalculatorParams {
  application?: string;
  calculator?: string;
}

export const useDeleteCalculator = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useDeleteCalculator'],
    mutationFn: ({ application, calculator }: DeleteCalculatorParams) =>
      clientApi.delete(`applications/${application}/forms/calculators/${calculator}`),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({
        queryKey: ['applications', application, 'forms', 'feasibility'],
      });
    },
  });
};
