import { useMutation } from '@tanstack/react-query';
import { format } from 'date-fns';
import { DateFormat } from '../../constants';
import { useHttpClientContext } from '../../providers';
import { useDownload } from '../useDownload';

type DownloadRepaymentScheduleRequest = {
  application: string;
  calculator?: string;
};

export const useDownloadRepaymentSchedule = () => {
  const { client } = useHttpClientContext();
  const { download } = useDownload();

  return useMutation({
    mutationKey: ['useDownloadRepaymentSchedule'],
    mutationFn: ({ application, calculator }: DownloadRepaymentScheduleRequest) =>
      client.get<Blob>(
        `/calculators/${application}/structured-payments/${calculator ?? 'for-loan'}/download-pdf`,
        undefined,
        { responseType: 'blob' }
      ),
    onSuccess: (data) => {
      download({
        data,
        filename: `amortisation-repayment-schedule-${format(new Date(), DateFormat.DAY_MONTH_YEAR)}.pdf`,
      });
    },
  });
};
