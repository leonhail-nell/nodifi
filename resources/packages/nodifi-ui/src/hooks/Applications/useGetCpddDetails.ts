import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

export const useGetCpddDetails = (application?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Enablement.Data.Responses.CpddDetailsData>({
    queryKey: ['applications', application, 'enablement', 'cpdd'],
    queryFn: () => client.get(`applications/${application}/enablement/cpdd`),
  });
};
