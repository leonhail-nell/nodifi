import { useMutation } from '@tanstack/react-query';
import { format } from 'date-fns';
import { DateFormat } from '../../constants';
import { useHttpClientContext } from '../../providers';
import { useDownload } from '../useDownload';

type DownloadAmortisationCalculatorRequest = {
  application: string;
  calculator?: string;
};

export const useDownloadAmortisationCalculator = () => {
  const { client } = useHttpClientContext();
  const { download } = useDownload();

  return useMutation({
    mutationKey: ['useDownloadAmortisationCalculator'],
    mutationFn: async ({ application, calculator }: DownloadAmortisationCalculatorRequest) => {
      const data = await client.get<Blob>(
        `/calculators/${application}/structured-payments/${calculator ?? 'for-loan'}/download-csv`,
        undefined,
        {
          responseType: 'blob',
        }
      );

      return data;
    },
    onSuccess: (data) => {
      download({
        data,
        filename: `amortisation-schedule-${format(new Date(), DateFormat.DAY_MONTH_YEAR)}`,
      });
    },
  });
};
