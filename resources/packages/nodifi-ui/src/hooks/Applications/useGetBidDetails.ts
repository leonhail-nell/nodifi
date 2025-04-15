import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

export const useGetBidDetails = (application?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Enablement.Data.Responses.BidDetailsData>({
    queryKey: ['applications', application, 'enablement', 'bid'],
    queryFn: () => client.get(`applications/${application}/enablement/bid`),
    enabled: !!application,
  });
};
