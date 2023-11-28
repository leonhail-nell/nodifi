import { QuoteFormSchemaType } from '@/pages';
import { useHttpClientContext } from '@/providers';
import { transformQuoteForMutation, transformRunQuoteResponse } from '@/utils';
import { useQuery } from '@tanstack/react-query';
import { CreateQuoteRequest } from './useCreateQuote';

export const useRunQuote = (params?: QuoteFormSchemaType) => {
  const { client } = useHttpClientContext();
  let data: CreateQuoteRequest | undefined;

  if (params) {
    data = transformQuoteForMutation(params);
  }

  return useQuery({
    queryKey: ['useRunQuote', params],
    queryFn: () =>
      client.post<CreateQuoteRequest & { results: App.Data.Quotes.ResultData[] }, CreateQuoteRequest>(
        `quotes/run`,
        data
      ),
    enabled: !!data,
    select: (data) => transformRunQuoteResponse(data),
    keepPreviousData: true,
  });
};
