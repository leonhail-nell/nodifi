import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useReferences = (application?: string) => {
  return useQuery<App.ApplicationForms.References.Data.Responses.ReferenceData[]>({
    queryKey: ['applications', application, 'forms', 'references'],
    queryFn: () => clientApi.get(`applications/${application}/forms/references`),
    enabled: !!application,
  });
};
