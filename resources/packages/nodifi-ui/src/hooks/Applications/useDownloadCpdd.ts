import { useHttpClientContext } from '@/providers';
import { ValidationErrorResponse } from '@/types';
import { useMutation } from '@tanstack/react-query';
import { AxiosError } from 'axios';

interface UseDownloadCpddRequest {
  application?: string;
  data: {
    recommendationReason?: string;
  };
}

export const useDownloadCpdd = () => {
  const { client } = useHttpClientContext();

  return useMutation<Blob, AxiosError<ValidationErrorResponse>, UseDownloadCpddRequest>({
    mutationKey: ['useDownloadCpdd'],
    mutationFn: async (request: UseDownloadCpddRequest) => {
      const { application, data } = request;

      const response = await client.post<Blob>(`/applications/${application}/enablement/cpdd/generate-pdf`, data, {
        responseType: 'blob',
      });

      return response;
    },
    onSuccess: (data) => {
      const url = window.URL.createObjectURL(data);

      window.open(url, '_tab');
    },
  });
};
