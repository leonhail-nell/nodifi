import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

type DeleteApplicatonQuoteRequest = {
  application: string;
  applicationQuote: string;
};

export const useDeleteApplicationQuote = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, applicationQuote }: DeleteApplicatonQuoteRequest) =>
      client.delete(`applications/${application}/enablement/quotes/${applicationQuote}`),
    onSuccess: (_, { application }) => {
      queryClient.resetQueries({ queryKey: ['applications', application] });
    },
  });
};
