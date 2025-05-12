import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { format } from 'date-fns';
import { DateFormat } from '../../constants';
import { useDownload } from '../useDownload';

type DownloadAmortisationCalculatorRequest = {
  calculator?: string;
};

export const useDownloadLoanCalculatorCsv = () => {
  const { download } = useDownload();

  return useMutation({
    mutationKey: ['useDownloadAmortisationCalculator'],
    mutationFn: async ({ calculator }: DownloadAmortisationCalculatorRequest) => {
      const data = await clientApi.get<Blob>(
        `/calculators/structured-payments/${calculator ?? 'for-loan'}/download-csv`,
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
