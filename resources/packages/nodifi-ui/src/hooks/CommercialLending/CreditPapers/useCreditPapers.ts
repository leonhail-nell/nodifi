import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useCreditPapers = (application?: string) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['applications', application, 'forms', 'credit-papers'],
    queryFn: (): Promise<App.ApplicationForms.CreditPapers.Data.Responses.CreditPaperListData[]> =>
      client.get(`applications/${application}/forms/credit-papers`),
    enabled: !!application,
  });
};
