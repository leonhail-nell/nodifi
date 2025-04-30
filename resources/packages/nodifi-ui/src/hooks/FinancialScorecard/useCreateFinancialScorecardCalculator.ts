import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { FinancialScorecardCalculatorSchemaType } from './useFinancialScorecardForm';

export const useCreateFinancialScorecardCalculator = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: { application?: string; data?: FinancialScorecardCalculatorSchemaType }) =>
      clientApi.post(`applications/${application}/forms/calculators`, {
        ...data,
        parties: data?.input?.selectedBusiness ? [data.input.selectedBusiness] : [],
      }),
    onSuccess: (_, { application }) => {
      queryClient.resetQueries({ queryKey: ['applications', application] });
    },
  });
};
