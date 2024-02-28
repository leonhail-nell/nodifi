import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useEntities = (application?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Data.Applications.BusinessData[]>({
    queryKey: ['getEntities', application],
    queryFn: () => client.get(`applications/${application}/enquiry/entities`),
  });
};
