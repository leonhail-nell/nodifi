import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useCreditPaper = (application?: string, creditPaper?: string, options?: { useErrorBoundary: boolean }) => {
  return useQuery({
    queryKey: ['applications', application, 'forms', 'credit-papers', creditPaper],
    queryFn: (): Promise<App.ApplicationForms.CreditPapers.Data.Responses.CreditPaperData> =>
      clientApi.get(`applications/${application}/forms/credit-papers/${creditPaper}`),
    enabled: !!application && !!creditPaper,
    ...options,
  });
};
