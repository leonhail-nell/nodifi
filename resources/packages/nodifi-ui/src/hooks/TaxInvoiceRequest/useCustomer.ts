import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

export const useCustomer = (applicationGuid?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Data.Document.CustomerData>({
    queryKey: ['documents', 'tax-invoice-request', 'customer', applicationGuid],
    queryFn: () =>
      client.get('documents/tax-invoice-request/customer', {
        applicationGuid,
      }),
  });
};
