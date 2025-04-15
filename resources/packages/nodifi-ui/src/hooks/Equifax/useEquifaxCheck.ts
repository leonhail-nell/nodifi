import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

export const useEquifaxCheck = () => {
  const { client } = useHttpClientContext();

  return useQuery<App.Data.FeatureStatusData>({
    queryKey: ['equifax', 'group', 'check'],
    queryFn: () => client.get(`equifax/group/check`),
  });
};
