import { useHttpClientContext } from '@/providers';
import { QueryKeys } from '@/utils/queryKeys';
import { useQuery } from '@tanstack/react-query';

export const useApplicationPeople = (application?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.People.Data.Responses.PersonData[]>({
    queryKey: QueryKeys.applications.forms.people.index(application ?? ''),
    queryFn: () => client.get(`applications/${application}/forms/people`),
  });
};
