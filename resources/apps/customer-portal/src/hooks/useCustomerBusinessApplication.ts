import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useCustomerBusinessApplication = (applicationId?: string, options?: { useErrorBoundary: boolean }) => {
  return useQuery<App.Data.Applications.Customer.BusinessApplicationData>({
    queryKey: ['applications', applicationId, 'details', 'customer', 'business'],
    queryFn: () => clientApi.get(`applications/${applicationId}/customer/business/`),
    enabled: !!applicationId,
    ...options,
  });
};
