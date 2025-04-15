import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

export const useGetPolicy = (application?: string, policy?: string, options?: { useErrorBoundary: boolean }) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['applications', application, 'enablement', 'securities', policy],
    queryFn: () =>
      client.get<App.Enablement.Data.Responses.PolicyData>(`applications/${application}/enablement/policies/${policy}`),
    enabled: !!application && !!policy,
    ...options,
  });
};
