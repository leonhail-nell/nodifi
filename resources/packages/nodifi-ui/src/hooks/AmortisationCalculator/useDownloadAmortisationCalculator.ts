import { DateFormat } from '@/constants';
import { useHttpClientContext } from '@/providers';
import { useMutation } from '@tanstack/react-query';
import { format } from 'date-fns';

type DownloadAmortisationCalculatorRequest = {
  application: string;
  calculator?: string;
};

export const useDownloadAmortisationCalculator = () => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationKey: ['useDownloadAmortisationCalculator'],
    mutationFn: async ({ application, calculator }: DownloadAmortisationCalculatorRequest) => {
      const data = await client.get<string>(
        `/calculators/${application}/structured-payments/${calculator ?? 'for-loan'}/download`,
        undefined,
        {
          responseType: 'blob',
        }
      );

      return data;
    },
    onSuccess: (data) => {
      const url = window.URL.createObjectURL(new Blob([data]));
      const link = document.createElement('a');
      link.href = url;
      link.setAttribute('download', `amortisation-schedule-${format(new Date(), DateFormat.DAY_MONTH_YEAR)}.csv`);
      document.body.appendChild(link);
      link.click();

      setTimeout(() => {
        document.body.removeChild(link);
        window.URL.revokeObjectURL(url);
      }, 1000);
    },
  });
};
