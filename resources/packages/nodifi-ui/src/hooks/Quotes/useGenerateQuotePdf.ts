import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

export type GenerateQuotePdfRequest = {
  id: string;
  lenders: string[];
};

export const useGenerateQuotePdf = () => {
  return useMutation({
    mutationKey: ['generateQuotePdf'],
    mutationFn: (data: GenerateQuotePdfRequest) =>
      clientApi.post<{ 'file-url': string }, GenerateQuotePdfRequest>(`quotes/${data.id}/generate-pdf`, data),
    onSuccess: (data) => window.open(data['file-url'], '_blank', 'noreferrer'),
  });
};
