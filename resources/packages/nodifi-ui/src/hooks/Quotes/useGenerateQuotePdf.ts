import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { format } from 'date-fns';
import { DateFormat } from '../../constants';
import { useDownload } from '../useDownload';

export type GenerateQuotePdfRequest = {
  id: string;
  lenders: string[];
};

export const useGenerateQuotePdf = () => {
  const { download } = useDownload();

  return useMutation({
    mutationKey: ['generateQuotePdf'],
    mutationFn: (data: GenerateQuotePdfRequest) =>
      clientApi.post<Blob, GenerateQuotePdfRequest>(`quotes/${data.id}/generate-pdf`, data, {
        responseType: 'blob',
      }),
    onSuccess: (data) => {
      download({
        data,
        filename: `generated-indicative-finance-quote-${format(new Date(), DateFormat.DAY_MONTH_YEAR)}`,
      });
    },
  });
};
