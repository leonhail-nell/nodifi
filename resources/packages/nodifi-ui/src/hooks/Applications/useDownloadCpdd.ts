import { DateFormat } from '@/constants';
import { useHttpClientContext } from '@/providers';
import { useMutation } from '@tanstack/react-query';
import { format } from 'date-fns';

interface useDownloadCpddRequest {
  application?: string;
  data: {
    recommendationReason?: string;
  };
}

export const useDownloadCpdd = () => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationKey: ['useDownloadCpdd'],
    mutationFn: async (request: useDownloadCpddRequest) => {
      const { application, data } = request;

      const response = await client.post<string>(`/applications/${application}/enablement/cpdd/generate-pdf`, data, {
        responseType: 'blob',
      });

      return response;
    },
    onSuccess: (data) => {
      const url = window.URL.createObjectURL(new Blob([data]));
      const link = document.createElement('a');
      link.href = url;
      link.setAttribute('download', `cpdd-${format(new Date(), DateFormat.DAY_MONTH_YEAR)}.pdf`);
      document.body.appendChild(link);
      link.click();

      setTimeout(() => {
        document.body.removeChild(link);
        window.URL.revokeObjectURL(url);
      }, 1000);
    },
  });
};
