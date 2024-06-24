import { useHttpClientContext } from '@/providers';
import { StatementOfPositionCalculatorFormSchemaType } from '@/schemas';
import { useMutation, useQueryClient } from '@tanstack/react-query';

export const useCreateStatementOfPositionCalculator = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: { application?: string; data?: StatementOfPositionCalculatorFormSchemaType }) =>
      client.post(`applications/${application}/forms/calculators`, {
        ...data,
        parties: data?.input.parties,
      }),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['useFeasibility'] });
      queryClient.invalidateQueries({ queryKey: ['getCalculators'] });
    },
  });
};
