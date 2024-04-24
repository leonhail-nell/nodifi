import { useHttpClientContext } from '@/providers';
import { transformStatementOfPosition } from '@/utils';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { StatementOfPositionCalculatorFormSchemaType } from './useStatementOfPositionForm';

export const useCreateStatementOfPositionCalculator = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: { application?: string; data?: StatementOfPositionCalculatorFormSchemaType }) =>
      client.post(`applications/${application}/forms/calculators`, {
        ...data,
        parties: data?.input.parties,
        input: transformStatementOfPosition(data),
      }),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['useFeasibility'] });
      queryClient.invalidateQueries({ queryKey: ['useFeasibility'] });
    },
  });
};
