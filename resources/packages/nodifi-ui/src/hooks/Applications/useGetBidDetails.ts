import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetBidDetails = (application?: string) => {
  return useQuery<App.Enablement.Data.Responses.BidDetailsData>({
    queryKey: ['applications', application, 'enablement', 'bid'],
    queryFn: () => clientApi.get(`applications/${application}/enablement/bid`),
    enabled: !!application,
  });
};
