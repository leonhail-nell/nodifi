import { CreateQuoteRequest } from '@/hooks';
import { useHttpClientContext } from '@/providers';
import { QuoteFormSchemaType } from '@/schemas';
import { transformQuoteForMutation, transformRunQuoteResponse } from '@/utils';
import { useQuery } from '@tanstack/react-query';

export const useRunQuote = (params?: QuoteFormSchemaType) => {
  const { client } = useHttpClientContext();
  let data: CreateQuoteRequest | undefined;

  if (params) {
    data = transformQuoteForMutation(params, params.template);
  }

  return useQuery({
    queryKey: ['quotes', 'run', params],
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
