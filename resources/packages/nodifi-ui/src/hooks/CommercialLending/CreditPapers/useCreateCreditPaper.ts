import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

export const useCreateCreditPaper = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application }: { application?: string }) =>
      clientApi.post<App.ApplicationForms.CreditPapers.Data.Responses.CreditPaperData, []>(
        `applications/${application}/forms/credit-papers`
      ),
    onSuccess: (_, { application }) => {
      queryClient.resetQueries({ queryKey: ['applications', application] });
    },
  });
};
