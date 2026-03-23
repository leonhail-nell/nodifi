import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

export const useDuplicateCreditPaper = () => {
  return useMutation({
    mutationFn: ({ application, creditPaper }: { application: string; creditPaper: string }) =>
      clientApi.post(`applications/${application}/forms/credit-papers/${creditPaper}/duplicate`),
  });
};
