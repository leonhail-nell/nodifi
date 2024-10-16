import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useGetCpddDetails = (application?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Enablement.Data.Responses.CpddDetailsData>({
    queryKey: ['useGetCpddDetails', application],
    queryFn: () => client.get(`applications/${application}/enablement/cpdd`),
  });
};
