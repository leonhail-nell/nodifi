import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useClientPortalConfiguration = (application?: string, person?: string) => {
  return useQuery<App.ClientPortal.Data.Responses.ClientPortalConfigurationData | undefined>({
    queryKey: ['applications', application, 'enablement', 'client-portal', 'configuration', person],
    queryFn: () => clientApi.get(`applications/${application}/enablement/client-portal/configuration/${person}`),
    enabled: !!application && !!person,
  });
};
