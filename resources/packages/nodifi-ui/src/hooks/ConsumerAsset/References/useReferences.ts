import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';

export const useReferences = (application?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.References.Data.Responses.ReferenceData[]>({
    queryKey: ['applications', application, 'forms', 'references'],
    queryFn: () => client.get(`applications/${application}/forms/references`),
    enabled: !!application,
  });
};
