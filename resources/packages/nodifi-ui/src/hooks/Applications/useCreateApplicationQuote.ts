import { TypeOfEnablementQuotesEnumsApplicationQuoteType } from '@nodifi/types';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

type CreateApplicationQuoteRequest = {
  application: string;
  data: {
    type: TypeOfEnablementQuotesEnumsApplicationQuoteType;
  };
};

export const useCreateApplicationQuote = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: CreateApplicationQuoteRequest) =>
      client.post<App.Enablement.Quotes.Data.Responses.ApplicationQuoteData>(
        `applications/${application}/enablement/quotes`,
        data
      ),
    onSuccess: (_, { application }) => {
      queryClient.resetQueries({ queryKey: ['applications', application] });
    },
  });
};
