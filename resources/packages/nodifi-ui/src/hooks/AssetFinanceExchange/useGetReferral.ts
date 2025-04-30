import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetReferral = (application?: string, options?: { useErrorBoundary: boolean }) => {
  return useQuery<App.PartnerPortal.Referrals.Data.Responses.ReferralData>({
    queryKey: ['partner-portal', 'referrals', application],
    queryFn: () => clientApi.get(`partner-portal/referrals/${application}`),
    enabled: !!application,
    ...options,
  });
};
