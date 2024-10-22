import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useCopyableAddressHistories = (application?: string, person?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.Data.Responses.PersonData[]>({
    queryKey: ['applications', application, 'forms', 'people', person, 'copyable-address-histories'],
    queryFn: () => client.get(`applications/${application}/forms/people/${person}/copyable-address-histories`),
    enabled: !!application && !!person,
  });
};
