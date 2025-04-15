import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';

export const useAvailableSecuritiesOwners = (
  application?: string,
  scenario?: string,
  options?: { useErrorBoundary: boolean }
) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['applications', application, 'forms', 'commercial-scenarios', 'available-securities-owners'],
    queryFn: (): Promise<{
      businesses: App.ApplicationForms.Data.Responses.BusinessData[];
      people: App.ApplicationForms.Data.Responses.PersonData[];
    }> => client.get(`applications/${application}/forms/commercial-scenarios/${scenario}/available-securities-owners`),
    enabled: !!application && !!scenario,
    ...options,
  });
};
