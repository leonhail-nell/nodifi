import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';

export const useCreditPaperGroupUsers = (
  application?: string,
  creditPaper?: string,
  options?: { useErrorBoundary: boolean }
) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['applications', application, 'forms', 'credit-papers', creditPaper, 'group-users'],
    queryFn: (): Promise<
      App.ApplicationForms.CreditPapers.Data.Responses.CreditPaperContent.BrokerContactDetailsUserData[]
    > => client.get(`applications/${application}/forms/credit-papers/${creditPaper}/group-users`),
    enabled: !!application && !!creditPaper,
    ...options,
  });
};
