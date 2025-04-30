import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';
import { QueryKeys } from '../../utils';

export const useApplicationPeople = (application?: string) => {
  return useQuery<App.ApplicationForms.People.Data.Responses.PersonData[]>({
    queryKey: QueryKeys.applications.forms.people.index(application ?? ''),
    queryFn: () => clientApi.get(`applications/${application}/forms/people`),
  });
};
