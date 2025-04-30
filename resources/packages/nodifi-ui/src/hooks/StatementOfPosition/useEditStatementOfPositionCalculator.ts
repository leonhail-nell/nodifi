import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { StatementOfPositionCalculatorFormSchemaType } from '../../schemas';

export const useEditStatementOfPositionCalculator = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({
      application,
      calculator,
      data,
    }: {
      application?: string;
      calculator: string;
      data?: StatementOfPositionCalculatorFormSchemaType;
    }) =>
      clientApi.patch(`applications/${application}/forms/calculators/${calculator}`, {
        ...data,
        parties: data?.input?.parties ?? [],
      }),
    onSuccess: (_, { application }) => {
      queryClient.resetQueries({ queryKey: ['applications', application] });
    },
  });
};
