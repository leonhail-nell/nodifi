import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useLenders = () => {
  const { client } = useHttpClientContext();

  return useQuery<App.Data.LenderData[]>({
    queryKey: ['TaxInvoiceRequest/getLenders'],
    queryFn: () => client.get('documents/tax-invoice-request/lenders'),
  });
};
