import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

export const useApplicationQuote = (application?: string, quote?: string, options?: { useErrorBoundary: boolean }) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Enablement.Quotes.Data.Responses.ApplicationQuoteData>({
    queryKey: ['applications', application, 'enablement', 'quotes', quote],
    queryFn: () => client.get(`applications/${application}/enablement/quotes/${quote}`),
    enabled: !!application && !!quote,
    ...options,
  });
};
