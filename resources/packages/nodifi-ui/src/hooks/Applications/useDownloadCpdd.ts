import { useHttpClientContext } from '@/providers';
import { useMutation } from '@tanstack/react-query';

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
      const url = window.URL.createObjectURL(new Blob([data], { type: 'application/pdf' }));

      window.open(url, '_tab');

      setTimeout(() => {
        window.URL.revokeObjectURL(url);
      }, 1000);
    },
  });
};
