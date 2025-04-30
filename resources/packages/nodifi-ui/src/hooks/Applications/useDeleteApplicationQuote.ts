import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type DeleteApplicatonQuoteRequest = {
  application: string;
  applicationQuote: string;
};

export const useDeleteApplicationQuote = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, applicationQuote }: DeleteApplicatonQuoteRequest) =>
      clientApi.delete(`applications/${application}/enablement/quotes/${applicationQuote}`),
    onSuccess: (_, { application }) => {
      queryClient.resetQueries({ queryKey: ['applications', application] });
    },
  });
};
