import { clientApi } from '@nodifi/client-api';
import { keepPreviousData, useQuery } from '@tanstack/react-query';
import { QuoteFormSchemaType } from '../../schemas';
import { transformQuoteForMutation, transformRunQuoteResponse } from '../../utils';
import { CreateQuoteRequest } from './useCreateQuote';

export const useRunQuote = (params?: QuoteFormSchemaType) => {
  let data: CreateQuoteRequest | undefined;

  if (params) {
    data = transformQuoteForMutation(params, params.template);
  }

  return useQuery({
    queryKey: ['quotes', 'run', params],
    queryFn: () =>
      clientApi.post<CreateQuoteRequest & { results: App.Data.Quotes.ResultData[] }, CreateQuoteRequest>(
        `quotes/run`,
        data
      ),
    enabled: !!data,
    select: (data) => transformRunQuoteResponse(data),
    placeholderData: keepPreviousData,
  });
};
