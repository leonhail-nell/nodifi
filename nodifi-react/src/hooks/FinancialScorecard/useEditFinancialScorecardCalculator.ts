import { useHttpClientContext } from '@/providers';
import { useMutation } from '@tanstack/react-query';
import { FinancialScorecardCalculatorSchemaType } from './useFinancialScorecardForm';

export const useEditFinancialScorecardCalculator = () => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationFn: ({
      application,
      calculator,
      data,
    }: {
      application?: string;
      calculator?: string;
      data?: FinancialScorecardCalculatorSchemaType;
    }) =>
      client.patch(`applications/${application}/forms/calculators/${calculator}`, {
        ...data,
        parties: data?.input?.selectedBusiness ? [data.input.selectedBusiness] : [],
      }),
  });
};
