import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';

export const useDeleteCreditPaper = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, creditPaper }: { application?: string; creditPaper: string }) =>
      client.delete(`applications/${application}/forms/credit-papers/${creditPaper}`),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'credit-papers'] });
    },
  });
};
