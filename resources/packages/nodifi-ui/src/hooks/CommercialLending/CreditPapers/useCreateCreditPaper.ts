import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';

export const useCreateCreditPaper = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application }: { application?: string }) =>
      client.post<App.ApplicationForms.CreditPapers.Data.Responses.CreditPaperData, []>(
        `applications/${application}/forms/credit-papers`
      ),
    onSuccess: (_, { application }) => {
      queryClient.resetQueries({ queryKey: ['applications', application] });
    },
  });
};
