import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const usePersonAddresses = (application?: string, person?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.People.Data.Responses.OccupancyData[]>({
    queryKey: ['applications', application, 'forms', 'people', person, 'addresses'],
    queryFn: () => client.get(`applications/${application}/forms/people/${person}/addresses`),
    enabled: !!application && !!person,
  });
};
