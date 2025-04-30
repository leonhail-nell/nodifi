import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { format } from 'date-fns';
import { DateFormat } from '../../constants';
import { useDownload } from '../useDownload';

type EquifaxDownloadReportsCsvRequest = {
  dateFrom: string;
  dateTo: string;
};

export const useEquifaxDownloadReportsCsv = () => {
  const { download } = useDownload();

  return useMutation({
    mutationKey: ['useEquifaxDownloadReportsCsv'],
    mutationFn: async ({ dateFrom, dateTo }: EquifaxDownloadReportsCsvRequest) => {
      const data = await clientApi.get<Blob>(
        `/equifax/download-reports`,
        { dateFrom, dateTo },
        {
          responseType: 'blob',
        }
      );

      return data;
    },
    onSuccess: (data) => {
      download({
        data,
        filename: `equifax-reports-${format(new Date(), DateFormat.DAY_MONTH_YEAR)}`,
      });
    },
  });
};
