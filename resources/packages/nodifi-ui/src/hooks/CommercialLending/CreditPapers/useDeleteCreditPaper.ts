import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

export const useDeleteCreditPaper = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, creditPaper }: { application?: string; creditPaper: string }) =>
      clientApi.delete(`applications/${application}/forms/credit-papers/${creditPaper}`),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'credit-papers'] });
    },
  });
};
