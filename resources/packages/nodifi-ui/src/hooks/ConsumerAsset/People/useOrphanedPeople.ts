import { clientApi } from '@nodifi/client-api';
import { queryKeys } from '@nodifi/utils';
import { useQuery } from '@tanstack/react-query';

export const useOrphanedPeople = (application?: string) => {
  return useQuery({
    queryKey: queryKeys.applications.forms.people.orphanedPeople(application ?? ''),
    queryFn: () =>
      clientApi.get<App.ApplicationForms.Data.Responses.PersonData[]>(
        `applications/${application}/forms/people/orphaned-people`
      ),
  });
};
