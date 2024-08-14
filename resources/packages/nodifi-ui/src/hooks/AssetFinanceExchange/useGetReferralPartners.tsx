import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useGetReferralPartners = () => {
  const { client } = useHttpClientContext();

  return useQuery<App.Data.Groups.GroupListData[]>({
    queryKey: ['useGetReferralPartners'],
    queryFn: () => client.get(`referral-hubs/owned/available-groups`),
  });
};
