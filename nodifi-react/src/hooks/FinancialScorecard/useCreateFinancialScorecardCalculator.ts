import { useHttpClientContext } from '@/providers';
import { NodifiEnumKindsBusiness } from '@/types/enums';
import { useMutation } from '@tanstack/react-query';
import { FinancialScorecardCalculatorSchemaType } from './useFinancialScorecardForm';

export const useCreateFinancialScorecardCalculator = () => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationFn: ({ application, data }: { application?: string; data?: FinancialScorecardCalculatorSchemaType }) =>
      client.post(`applications/${application}/forms/calculators`, {
        ...data,
        parties: [{ id: data?.input?.businessId, kind_id: NodifiEnumKindsBusiness.Business }],
      }),
  });
};
