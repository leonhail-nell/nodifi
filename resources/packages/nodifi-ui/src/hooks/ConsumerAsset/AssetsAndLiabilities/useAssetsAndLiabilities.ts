import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useAssetsAndLiabilities = (application?: string, options?: { useErrorBoundary: boolean }) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.AssetsAndLiabilities.Data.Responses.IndexData>({
    queryKey: ['useAssetsAndLiabilities', application],
    queryFn: () => client.get(`applications/${application}/forms/assets-liabilities`),
    enabled: !!application,
    ...options,
  });
};
