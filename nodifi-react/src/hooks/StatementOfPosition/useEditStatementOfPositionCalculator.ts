import { useHttpClientContext } from '@/providers';
import { StatementOfPositionCalculatorFormSchemaType } from '@/schemas';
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
        parties: data?.input?.parties ?? [],
      }),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['useFeasibility'] });
      queryClient.invalidateQueries({ queryKey: ['getCalculators'] });
    },
  });
};
