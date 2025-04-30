import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

export const useDuplicateCreditPaper = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, creditPaper }: { application: string; creditPaper: string }) =>
      clientApi.post(`applications/${application}/forms/credit-papers/${creditPaper}/duplicate`),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'credit-papers'] });
    },
  });
};
