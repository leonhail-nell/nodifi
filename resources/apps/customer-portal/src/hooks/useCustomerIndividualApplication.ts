import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useCustomerIndividualApplication = (applicationId?: string, options?: { useErrorBoundary: boolean }) => {
  return useQuery<App.Data.Applications.Customer.IndividualApplicationData>({
    queryKey: ['applications', applicationId, 'details', 'customer', 'individual'],
    queryFn: () => clientApi.get(`applications/${applicationId}/customer/individual/`),
    enabled: !!applicationId,
    ...options,
  });
};
