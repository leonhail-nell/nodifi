import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useGetSecurities = (application?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Enablement.Data.Responses.SecurityIndexData[]>({
    queryKey: ['applications', application, 'enablement', 'securities'],
    queryFn: () => client.get(`applications/${application}/enablement/securities`),
    enabled: !!application,
  });
};
