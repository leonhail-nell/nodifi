import { DateFormat } from '@/constants';
import { useHttpClientContext } from '@/providers';
import { useMutation } from '@tanstack/react-query';
import { format } from 'date-fns';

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

  return useMutation({
    mutationKey: ['useDownloadBrokerageAndOriginationFeeInvoice'],
    mutationFn: async (request: DownloadBrokerageAndOriginationFeeInvoiceRequest) => {
      const data = await client.get<string>(`/documents/brokerage-and-origination-invoice/download`, request, {
        responseType: 'blob',
      });

      return data;
    },
    onSuccess: (data) => {
      const url = window.URL.createObjectURL(new Blob([data]));
      const link = document.createElement('a');
      link.href = url;
      link.setAttribute(
        'download',
        `brokerage-and-origination-invoice-${format(new Date(), DateFormat.DAY_MONTH_YEAR)}.pdf`
      );
      document.body.appendChild(link);
      link.click();

      setTimeout(() => {
        document.body.removeChild(link);
        window.URL.revokeObjectURL(url);
      }, 1000);
    },
  });
};
