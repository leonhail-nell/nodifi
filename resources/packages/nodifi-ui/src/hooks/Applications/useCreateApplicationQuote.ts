import { useHttpClientContext } from '@/providers';
import { TypeOfEnablementQuotesEnumsApplicationQuoteType } from '@/types/enums';
import { useMutation, useQueryClient } from '@tanstack/react-query';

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
    onSuccess: () => {
      queryClient.resetQueries({ queryKey: ['useApplicationQuotes'] });
      queryClient.resetQueries({ queryKey: ['useApplicationQuote'] });
    },
  });
};
