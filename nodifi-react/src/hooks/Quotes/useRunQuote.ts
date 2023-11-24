import { CreateQuoteRequest } from '@/hooks';
import { useHttpClientContext } from '@/providers';
import { useMutation } from '@tanstack/react-query';

export const useRunQuote = () => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationFn: (params: CreateQuoteRequest) =>
      client.post<App.Data.Quotes.QuoteSettingDetailedData, unknown>(`quotes/run`, params),
  });
};
