import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetReferralHub = (id?: string) => {
  return useQuery({
    queryKey: ['referral-hubs', id],
    queryFn: (): Promise<App.ReferralHubs.Data.ReferralHubData> => clientApi.get(`referral-hubs/${id}`),
    enabled: !!id,
  });
};
