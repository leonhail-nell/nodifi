import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

export const useGetReferral = (application?: string, options?: { useErrorBoundary: boolean }) => {
  const { client } = useHttpClientContext();

  return useQuery<App.PartnerPortal.Referrals.Data.Responses.ReferralData>({
    queryKey: ['partner-portal', 'referrals', application],
    queryFn: () => client.get(`partner-portal/referrals/${application}`),
    enabled: !!application,
    ...options,
  });
};
