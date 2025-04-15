import {
  EnumsDocumentsBrokerageAndOriginationInvoiceTarget,
  TypeOfEnumsDocumentsBrokerageAndOriginationInvoiceTarget,
  TypeOfEnumsDocumentsBrokerageAndOriginationInvoiceType,
} from '@nodifi/types';
import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

export const useSuggestedTarget = (
  invoiceType: TypeOfEnumsDocumentsBrokerageAndOriginationInvoiceType | null,
  lenderSlug: string | null,
  applicationGuid?: string
) => {
  const { client } = useHttpClientContext();

  return useQuery<TypeOfEnumsDocumentsBrokerageAndOriginationInvoiceTarget>({
    queryKey: [
      'documents',
      'brokerage-and-origination-invoice',
      'suggested-target',
      invoiceType,
      lenderSlug,
      applicationGuid,
    ],
    queryFn: async () => {
      if (!invoiceType || !lenderSlug || !applicationGuid) {
        return EnumsDocumentsBrokerageAndOriginationInvoiceTarget.Customer;
      }

      const data = await client.get<{ target: TypeOfEnumsDocumentsBrokerageAndOriginationInvoiceTarget }, object>(
        'documents/brokerage-and-origination-invoice/suggested-target',
        {
          invoiceType,
          lenderSlug,
          applicationGuid,
        }
      );

      return data.target;
    },
    keepPreviousData: true,
  });
};
