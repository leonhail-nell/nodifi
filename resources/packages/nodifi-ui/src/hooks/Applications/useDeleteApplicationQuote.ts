import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

type DeleteApplicatonQuoteRequest = {
  application: string;
  applicationQuote: string;
};

export const useDeleteApplicationQuote = () => {
  return useMutation({
    mutationFn: ({ application, applicationQuote }: DeleteApplicatonQuoteRequest) =>
      clientApi.delete(`applications/${application}/enablement/quotes/${applicationQuote}`),
  });
};
