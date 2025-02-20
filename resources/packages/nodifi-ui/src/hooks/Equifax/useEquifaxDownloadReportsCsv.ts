import { DateFormat } from '@/constants';
import { useHttpClientContext } from '@/providers';
import { useMutation } from '@tanstack/react-query';
import { format } from 'date-fns';
import { useDownload } from '../common';

type EquifaxDownloadReportsCsvRequest = {
  startDate: string;
  endDate: string;
};

export const useEquifaxDownloadReportsCsv = () => {
  const { client } = useHttpClientContext();
  const { download } = useDownload();

  return useMutation({
    mutationKey: ['useEquifaxDownloadReportsCsv'],
    mutationFn: async ({ startDate, endDate }: EquifaxDownloadReportsCsvRequest) => {
      const data = await client.get<Blob>(
        `/equifax/download-reports`,
        { startDate, endDate },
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
