import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

export const useCreateCreditPaper = () => {
  return useMutation({
    mutationFn: ({ application }: { application?: string }) =>
      clientApi.post<App.ApplicationForms.CreditPapers.Data.Responses.CreditPaperData, []>(
        `applications/${application}/forms/credit-papers`
      ),
  });
};
