import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetPolicy = (application?: string, policy?: string, options?: { useErrorBoundary: boolean }) => {
  return useQuery({
    queryKey: ['applications', application, 'enablement', 'securities', policy],
    queryFn: () =>
      clientApi.get<App.Enablement.Data.Responses.PolicyData>(
        `applications/${application}/enablement/policies/${policy}`
      ),
    enabled: !!application && !!policy,
    ...options,
  });
};
