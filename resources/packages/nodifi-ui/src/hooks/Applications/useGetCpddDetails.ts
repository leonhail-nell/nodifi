import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetCpddDetails = (application?: string) => {
  return useQuery<App.Enablement.Data.Responses.CpddDetailsData>({
    queryKey: ['applications', application, 'enablement', 'cpdd'],
    queryFn: () => clientApi.get(`applications/${application}/enablement/cpdd`),
  });
};
