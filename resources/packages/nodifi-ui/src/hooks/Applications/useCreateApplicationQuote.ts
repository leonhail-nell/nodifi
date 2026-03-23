import { clientApi } from '@nodifi/client-api';
import { TypeOfEnumsQuoteSourceType } from '@nodifi/types';
import { useMutation } from '@tanstack/react-query';

type CreateApplicationQuoteRequest = {
  application: string;
  data: {
    type: TypeOfEnumsQuoteSourceType;
  };
};

export const useCreateApplicationQuote = () => {
  return useMutation({
    mutationFn: ({ application, data }: CreateApplicationQuoteRequest) =>
      clientApi.post<App.Enablement.Quotes.Data.Responses.ApplicationQuoteData>(
        `applications/${application}/enablement/quotes`,
        data
      ),
  });
};
