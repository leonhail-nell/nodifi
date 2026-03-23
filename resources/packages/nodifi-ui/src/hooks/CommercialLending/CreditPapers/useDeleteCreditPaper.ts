import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

export const useDeleteCreditPaper = () => {
  return useMutation({
    mutationFn: ({ application, creditPaper }: { application?: string; creditPaper: string }) =>
      clientApi.delete(`applications/${application}/forms/credit-papers/${creditPaper}`),
  });
};
