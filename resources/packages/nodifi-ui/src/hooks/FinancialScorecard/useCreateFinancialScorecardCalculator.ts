import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { FinancialScorecardCalculatorSchemaType } from '../../schemas';

export const useCreateFinancialScorecardCalculator = () => {
  return useMutation({
    mutationFn: ({ application, data }: { application?: string; data?: FinancialScorecardCalculatorSchemaType }) =>
      clientApi.post(`applications/${application}/forms/calculators`, {
        ...data,
        parties: data?.input?.selectedBusiness ? [data.input.selectedBusiness] : [],
      }),
  });
};
