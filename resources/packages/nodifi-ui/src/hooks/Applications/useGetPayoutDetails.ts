import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetPayoutDetails = (
  application?: string,
  enabled: boolean = true,
  options?: { useErrorBoundary: boolean }
) => {
  return useQuery<App.Enablement.Data.Responses.PayoutData>({
    queryKey: ['applications', application, 'enablement', 'payout-details'],
    queryFn: () => clientApi.get(`applications/${application}/enablement/payout-details`),
    enabled: !!application && enabled,
    ...options,
  });
};
