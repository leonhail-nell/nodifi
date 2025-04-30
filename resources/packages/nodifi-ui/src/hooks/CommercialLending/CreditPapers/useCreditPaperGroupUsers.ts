import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useCreditPaperGroupUsers = (
  application?: string,
  creditPaper?: string,
  options?: { useErrorBoundary: boolean }
) => {
  return useQuery({
    queryKey: ['applications', application, 'forms', 'credit-papers', creditPaper, 'group-users'],
    queryFn: (): Promise<
      App.ApplicationForms.CreditPapers.Data.Responses.CreditPaperContent.BrokerContactDetailsUserData[]
    > => clientApi.get(`applications/${application}/forms/credit-papers/${creditPaper}/group-users`),
    enabled: !!application && !!creditPaper,
    ...options,
  });
};
