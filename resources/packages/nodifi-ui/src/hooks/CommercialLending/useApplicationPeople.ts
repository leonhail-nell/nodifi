import { clientApi } from '@nodifi/client-api';
import { queryKeys } from '@nodifi/utils';
import { useQuery } from '@tanstack/react-query';

export const useApplicationPeople = (application?: string) => {
  return useQuery<App.ApplicationForms.People.Data.Responses.PersonData[]>({
    queryKey: queryKeys.applications.forms.people.index(application ?? ''),
    queryFn: () => clientApi.get(`applications/${application}/forms/people`),
  });
};
