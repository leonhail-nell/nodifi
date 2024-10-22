import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useOrphanedPeople = (application?: string) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['applications', application, 'forms', 'people', 'orphaned-people'],
    queryFn: () =>
      client.get<App.ApplicationForms.Data.Responses.PersonData[]>(
        `applications/${application}/forms/people/orphaned-people`
      ),
  });
};
