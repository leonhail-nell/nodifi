import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useAssetsAndLiabilities = (application?: string, options?: { useErrorBoundary: boolean }) => {
  return useQuery<App.ApplicationForms.AssetsAndLiabilities.Data.Responses.IndexData>({
    queryKey: ['applications', application, 'forms', 'assets-liabilities'],
    queryFn: () => clientApi.get(`applications/${application}/forms/assets-liabilities`),
    enabled: !!application,
    ...options,
  });
};
