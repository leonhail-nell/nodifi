import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { StatementOfPositionCalculatorFormSchemaType } from '../../schemas';

export const useCreateStatementOfPositionCalculator = () => {
  return useMutation({
    mutationFn: ({ application, data }: { application?: string; data?: StatementOfPositionCalculatorFormSchemaType }) =>
      clientApi.post(`applications/${application}/forms/calculators`, {
        ...data,
        parties: data?.input.parties,
      }),
  });
};
