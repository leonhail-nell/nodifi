import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';

export const useDuplicateCreditPaper = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, creditPaper }: { application: string; creditPaper: string }) =>
      client.post(`applications/${application}/forms/credit-papers/${creditPaper}/duplicate`),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'credit-papers'] });
    },
  });
};
