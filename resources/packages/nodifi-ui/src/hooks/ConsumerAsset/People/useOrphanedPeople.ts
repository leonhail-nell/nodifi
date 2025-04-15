import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';
import { QueryKeys } from '../../../utils';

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
