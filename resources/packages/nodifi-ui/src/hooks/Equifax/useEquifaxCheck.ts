import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useEquifaxCheck = () => {
  return useQuery<App.Data.FeatureStatusData>({
    queryKey: ['equifax', 'group', 'check'],
    queryFn: () => clientApi.get(`equifax/group/check`),
  });
};
