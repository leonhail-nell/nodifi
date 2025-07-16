import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useCustomerApplications = (options?: { useErrorBoundary: boolean }) => {
  return useQuery<App.Data.Applications.CustomerApplicationData[]>({
    queryKey: ['customer', 'applications'],
    queryFn: () => clientApi.get(`applications/customer`),
    ...options,
  });
};
