import { useHttpClientContext } from '@/providers';
import { useMutation } from '@tanstack/react-query';
import { FinancialScorecardCalculatorSchemaType } from './useFinancialScorecardForm';

export const useCreateFinancialScorecardCalculator = () => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationFn: ({ application, data }: { application?: string; data?: FinancialScorecardCalculatorSchemaType }) =>
      client.post(`applications/${application}/forms/calculators`, {
        ...data,
        parties: data?.input?.selectedBusiness ? [data.input.selectedBusiness] : [],
      }),
  });
};
