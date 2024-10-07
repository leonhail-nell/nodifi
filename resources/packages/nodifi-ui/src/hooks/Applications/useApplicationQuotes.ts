import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useApplicationQuotes = (application?: string, options?: { useErrorBoundary: boolean }) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Enablement.Quotes.Data.Responses.ApplicationQuoteIndexData[]>({
    queryKey: ['useApplicationQuotes', application],
    queryFn: () => client.get(`applications/${application}/enablement/quotes/`),
    enabled: !!application,
    ...options,
  });
};
