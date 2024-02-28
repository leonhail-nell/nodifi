import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useRelatedEntities = (application?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Data.Applications.BusinessData[]>({
    queryKey: ['getRelatedEntities', application],
    queryFn: () => client.get(`applications/${application}/enquiry/related-entities`),
  });
};
