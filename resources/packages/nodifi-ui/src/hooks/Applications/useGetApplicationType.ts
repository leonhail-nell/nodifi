import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useGetApplicationType = (application?: string, enabled?: boolean) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Enablement.Data.ApplicationTypeData>({
    queryKey: ['useGetApplicationType', application],
    queryFn: () => client.get(`applications/${application}/enablement/application-type`),
    enabled,
  });
};
