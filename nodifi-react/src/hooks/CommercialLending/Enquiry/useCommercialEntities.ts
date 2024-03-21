import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useCommercialEntities = (application?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.Data.Responses.BusinessData[]>({
    queryKey: ['getCommercialEntities', application],
    queryFn: () => client.get(`applications/${application}/forms/enquiry/commercial-entities`),
  });
};
