import { StatementOfPositionCalculatorFormSchemaType } from '@/hooks';
import { useHttpClientContext } from '@/providers';
import { transformStatementOfPosition } from '@/utils';
import { useMutation, useQueryClient } from '@tanstack/react-query';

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
        parties: data?.input.parties,
        input: transformStatementOfPosition(data),
      }),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['useFeasibility'] });
      queryClient.invalidateQueries({ queryKey: ['getCalculators'] });
    },
  });
};
