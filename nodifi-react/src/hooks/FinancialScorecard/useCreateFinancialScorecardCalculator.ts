import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { FinancialScorecardCalculatorSchemaType } from './useFinancialScorecardForm';

export const useCreateFinancialScorecardCalculator = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: { application?: string; data?: FinancialScorecardCalculatorSchemaType }) =>
      client.post(`applications/${application}/forms/calculators`, {
        ...data,
        parties: data?.input?.selectedBusiness ? [data.input.selectedBusiness] : [],
      }),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['getCalculators'] });
      queryClient.invalidateQueries({ queryKey: ['useRoleTree'] });
      queryClient.invalidateQueries({ queryKey: ['useFinancialAnalysis'] });
    },
  });
};
