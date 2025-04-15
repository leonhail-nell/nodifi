import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';

export const useCommercialEntities = (application?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.Data.Responses.BusinessData[]>({
    queryKey: ['applications', application, 'forms', 'enquiry', 'commercial-entities'],
    queryFn: () => client.get(`applications/${application}/forms/enquiry/commercial-entities`),
  });
};
