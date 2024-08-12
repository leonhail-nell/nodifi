import { DateFormat } from '@/constants';
import { useHttpClientContext } from '@/providers';
import { useMutation } from '@tanstack/react-query';
import { format } from 'date-fns';

export const useDownloadAmortisationCalculator = () => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationKey: ['useDownloadAmortisationCalculator'],
    mutationFn: async (application: string) => {
      const data = await client.get<string>(`/calculators/${application}/structured-payments/download`, undefined, {
        responseType: 'blob',
      });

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
