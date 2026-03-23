import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

interface DeleteCalculatorParams {
  application?: string;
  calculator?: string;
}

export const useDeleteCalculator = () => {
  return useMutation({
    mutationKey: ['useDeleteCalculator'],
    mutationFn: ({ application, calculator }: DeleteCalculatorParams) =>
      clientApi.delete(`applications/${application}/forms/calculators/${calculator}`),
  });
};
