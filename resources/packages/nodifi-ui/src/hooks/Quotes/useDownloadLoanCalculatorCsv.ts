import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { format } from 'date-fns';
import { DateFormat } from '../../constants';
import { useDownload } from '../useDownload';

type DownloadAmortisationCalculatorCsvRequest = {
  calculator?: string;
};

export const useDownloadLoanCalculatorCsv = () => {
  const { download } = useDownload();

  return useMutation({
    mutationKey: ['useDownloadAmortisationCalculatorCsv'],
    mutationFn: async ({ calculator }: DownloadAmortisationCalculatorCsvRequest) => {
      const data = await clientApi.get<Blob>(`/loan-calculators/${calculator}/download`, undefined, {
        responseType: 'blob',
      });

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
