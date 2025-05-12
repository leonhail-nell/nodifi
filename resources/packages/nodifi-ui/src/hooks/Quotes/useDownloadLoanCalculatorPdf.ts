import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { format } from 'date-fns';
import { DateFormat } from '../../constants';
import { useDownload } from '../useDownload';

type DownloadRepaymentScheduleRequest = {
  calculator?: string;
};

export const useDownloadLoanCalculatorPdf = () => {
  const { download } = useDownload();

  return useMutation({
    mutationKey: ['useDownloadRepaymentSchedule'],
    mutationFn: ({ calculator }: DownloadRepaymentScheduleRequest) =>
      clientApi.get<Blob>(`/calculators/structured-payments/${calculator ?? 'for-loan'}/download-pdf`, undefined, {
        responseType: 'blob',
      }),
    onSuccess: (data) => {
      download({
        data,
        filename: `amortisation-repayment-schedule-${format(new Date(), DateFormat.DAY_MONTH_YEAR)}.pdf`,
      });
    },
  });
};
