import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useAvailableSecuritiesOwners = (
  application?: string,
  scenario?: string,
  options?: { useErrorBoundary: boolean }
) => {
  return useQuery({
    queryKey: ['applications', application, 'forms', 'commercial-scenarios', 'available-securities-owners'],
    queryFn: (): Promise<{
      businesses: App.ApplicationForms.Data.Responses.BusinessData[];
      people: App.ApplicationForms.Data.Responses.PersonData[];
    }> =>
      clientApi.get(`applications/${application}/forms/commercial-scenarios/${scenario}/available-securities-owners`),
    enabled: !!application && !!scenario,
    ...options,
  });
};
