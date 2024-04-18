import { useHttpClientContext } from '@/providers';
import { useMutation } from '@tanstack/react-query';

export const useCreateCreditPaper = () => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationFn: ({ application }: { application?: string }) =>
      client.post<App.ApplicationForms.CreditPapers.Data.Responses.CreditPaperData, []>(
        `applications/${application}/forms/credit-papers`
      ),
  });
};
