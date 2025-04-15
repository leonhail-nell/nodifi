import { useMutation } from '@tanstack/react-query';
import { format } from 'date-fns';
import { DateFormat } from '../../constants';
import { useHttpClientContext } from '../../providers';
import { useDownload } from '../useDownload';

type DownloadBrokerageAndOriginationFeeInvoiceRequest = {
  applicationGuid?: string;
  invoiceType: string | null;
  lenderSlug: string;
  invoiceTo: string;
  invoiceDate: Date | null;
  invoiceReference: string;
  lineItemDescription: string;
  priceIncGst: string;
};

export const useDownloadBrokerageAndOriginationFeeInvoice = () => {
  const { client } = useHttpClientContext();
  const { download } = useDownload();

  return useMutation({
    mutationKey: ['useDownloadBrokerageAndOriginationFeeInvoice'],
    mutationFn: async (request: DownloadBrokerageAndOriginationFeeInvoiceRequest) => {
      const data = await client.get<Blob>(`/documents/brokerage-and-origination-invoice/download`, request, {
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
