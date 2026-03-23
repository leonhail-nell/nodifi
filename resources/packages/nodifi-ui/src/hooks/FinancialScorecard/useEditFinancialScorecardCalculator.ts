import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { FinancialScorecardCalculatorSchemaType } from '../../schemas';

export const useEditFinancialScorecardCalculator = () => {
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
      clientApi.patch(`applications/${application}/forms/calculators/${calculator}`, {
        ...data,
        parties: data?.input?.selectedBusiness ? [data.input.selectedBusiness] : [],
      }),
  });
};
