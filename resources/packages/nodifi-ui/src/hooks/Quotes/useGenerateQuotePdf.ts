import { useMutation } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

export type GenerateQuotePdfRequest = {
  id: string;
  lenders: string[];
};

export const useGenerateQuotePdf = () => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationKey: ['generateQuotePdf'],
    mutationFn: (data: GenerateQuotePdfRequest) =>
      client.post<{ 'file-url': string }, GenerateQuotePdfRequest>(`quotes/${data.id}/generate-pdf`, data),
    onSuccess: (data) => window.open(data['file-url'], '_blank', 'noreferrer'),
  });
};
