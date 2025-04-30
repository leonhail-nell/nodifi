import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetApplicationType = (application?: string, enabled?: boolean) => {
  return useQuery<App.Enablement.Data.ApplicationTypeData>({
    queryKey: ['applications', application, 'enablement', 'application-type'],
    queryFn: () => clientApi.get(`applications/${application}/enablement/application-type`),
    enabled,
  });
};
