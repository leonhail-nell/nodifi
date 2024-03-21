import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useEquifaxCheck = () => {
  const { client } = useHttpClientContext();

  return useQuery<App.Data.FeatureStatusData>({
    queryKey: ['useEquifaxCheck'],
    queryFn: () => client.get(`equifax/group/check`),
  });
};
