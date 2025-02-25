import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useExportCreditPaper = (
  application?: string,
  creditPaper?: string,
  options?: { useErrorBoundary: boolean }
) => {
  const { client } = useHttpClientContext();

  return useQuery<Blob>({
    queryKey: ['applications', application, 'forms', 'credit-papers', creditPaper, 'export'],
    queryFn: () =>
      client.get(`applications/${application}/forms/credit-papers/${creditPaper}/export`, undefined, {
        responseType: 'blob',
      }),
    enabled: !!application && !!creditPaper,
    ...options,
  });
};
