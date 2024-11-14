import { useHttpClientContext } from '@/providers';
import { QueryKeys } from '@/utils';
import { useQuery } from '@tanstack/react-query';

export const useOrphanedPeople = (application?: string) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: QueryKeys.applications.forms.people.orphanedPeople(application ?? ''),
    queryFn: () =>
      client.get<App.ApplicationForms.Data.Responses.PersonData[]>(
        `applications/${application}/forms/people/orphaned-people`
      ),
  });
};
