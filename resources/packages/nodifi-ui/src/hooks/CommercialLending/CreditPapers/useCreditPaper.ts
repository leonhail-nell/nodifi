import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';

export const useCreditPaper = (application?: string, creditPaper?: string, options?: { useErrorBoundary: boolean }) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['applications', application, 'forms', 'credit-papers', creditPaper],
    queryFn: (): Promise<App.ApplicationForms.CreditPapers.Data.Responses.CreditPaperData> =>
      client.get(`applications/${application}/forms/credit-papers/${creditPaper}`),
    enabled: !!application && !!creditPaper,
    ...options,
  });
};
