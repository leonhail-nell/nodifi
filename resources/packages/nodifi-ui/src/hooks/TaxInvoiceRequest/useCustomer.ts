import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useCustomer = (applicationGuid?: string) => {
  return useQuery<App.Data.Document.CustomerData>({
    queryKey: ['documents', 'tax-invoice-request', 'customer', applicationGuid],
    queryFn: () =>
      clientApi.get('documents/tax-invoice-request/customer', {
        applicationGuid,
      }),
  });
};
