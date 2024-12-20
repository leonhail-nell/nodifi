import { DateFormat } from '@/constants';
import { useDownload } from '@/hooks';
import { useHttpClientContext } from '@/providers';
import { useMutation } from '@tanstack/react-query';
import { format } from 'date-fns';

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
