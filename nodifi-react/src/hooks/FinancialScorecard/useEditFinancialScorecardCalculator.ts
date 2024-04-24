import { useHttpClientContext } from '@/providers';
import { NodifiEnumKindsBusiness } from '@/types/enums';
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
        parties: [{ id: data?.input?.businessId, kind_id: NodifiEnumKindsBusiness.Business }],
      }),
  });
};
