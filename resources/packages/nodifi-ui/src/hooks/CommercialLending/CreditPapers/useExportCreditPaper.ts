import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useExportCreditPaper = (
  application?: string,
  creditPaper?: string,
  options?: { useErrorBoundary: boolean }
) => {
  return useQuery<Blob>({
    queryKey: ['applications', application, 'forms', 'credit-papers', creditPaper, 'export'],
    queryFn: () =>
      clientApi.get(`applications/${application}/forms/credit-papers/${creditPaper}/export`, undefined, {
        responseType: 'blob',
      }),
    enabled: !!application && !!creditPaper,
    ...options,
  });
};
