import { clientApi } from '@nodifi/client-api';
import {
  EnumsDocumentsBrokerageAndOriginationInvoiceTarget,
  TypeOfEnumsDocumentsBrokerageAndOriginationInvoiceTarget,
  TypeOfEnumsDocumentsBrokerageAndOriginationInvoiceType,
} from '@nodifi/types';
import { keepPreviousData, useQuery } from '@tanstack/react-query';

export const useSuggestedTarget = (
  invoiceType: TypeOfEnumsDocumentsBrokerageAndOriginationInvoiceType | null,
  lenderSlug: string | null,
  applicationGuid?: string
) => {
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

      const data = await clientApi.get<{ target: TypeOfEnumsDocumentsBrokerageAndOriginationInvoiceTarget }, object>(
        'documents/brokerage-and-origination-invoice/suggested-target',
        {
          invoiceType,
          lenderSlug,
          applicationGuid,
        }
      );

      return data.target;
    },
    placeholderData: keepPreviousData,
  });
};
