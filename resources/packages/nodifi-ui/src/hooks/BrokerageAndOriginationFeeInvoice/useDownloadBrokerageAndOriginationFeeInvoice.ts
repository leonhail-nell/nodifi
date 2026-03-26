import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { format } from 'date-fns';
import { DateFormat } from '../../constants';
import { useDownload } from '../useDownload';

type LineItem = {
  type: string;
  description: string;
  priceIncGst: string;
};

type DownloadBrokerageAndOriginationFeeInvoiceRequest = {
  applicationGuid?: string;
  invoiceType: string[];
  lenderSlug: string;
  invoiceTo: string;
  invoiceDate: Date | null;
  invoiceReference: string;
  lineItems: LineItem[];
};

export const useDownloadBrokerageAndOriginationFeeInvoice = () => {
  const { download } = useDownload();

  return useMutation({
    mutationKey: ['useDownloadBrokerageAndOriginationFeeInvoice'],
    mutationFn: async (request: DownloadBrokerageAndOriginationFeeInvoiceRequest) => {
      const data = await clientApi.get<Blob>(`/documents/brokerage-and-origination-invoice/download`, request, {
        responseType: 'blob',
      });

      return data;
    },
    onSuccess: (data) => {
      download({
        data,
        filename: `brokerage-and-origination-invoice-${format(new Date(), DateFormat.DAY_MONTH_YEAR)}`,
      });
    },
  });
};
