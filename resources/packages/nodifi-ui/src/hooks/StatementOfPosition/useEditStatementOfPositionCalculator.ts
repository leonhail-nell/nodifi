import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';
import { StatementOfPositionCalculatorFormSchemaType } from '../../schemas';

export const useEditStatementOfPositionCalculator = () => {
  const { client } = useHttpClientContext();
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
      client.patch(`applications/${application}/forms/calculators/${calculator}`, {
        ...data,
        parties: data?.input?.parties ?? [],
      }),
    onSuccess: (_, { application }) => {
      queryClient.resetQueries({ queryKey: ['applications', application] });
    },
  });
};
