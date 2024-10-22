import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useApplicationPeople = (application?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.People.Data.Responses.PersonData[]>({
    queryKey: ['applications', application, 'forms', 'people'],
    queryFn: () => client.get(`applications/${application}/forms/people`),
  });
};
