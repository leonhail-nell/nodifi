import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';
import { QueryKeys } from '../../../utils';

export const useOrphanedPeople = (application?: string) => {
  return useQuery({
    queryKey: QueryKeys.applications.forms.people.orphanedPeople(application ?? ''),
    queryFn: () =>
      clientApi.get<App.ApplicationForms.Data.Responses.PersonData[]>(
        `applications/${application}/forms/people/orphaned-people`
      ),
  });
};
