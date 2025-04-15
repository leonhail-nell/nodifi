import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

export const useApplicationQuotes = (application?: string, options?: { useErrorBoundary: boolean }) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Enablement.Quotes.Data.Responses.ApplicationQuoteIndexData[]>({
    queryKey: ['applications', application, 'enablement', 'quotes'],
    queryFn: () => client.get(`applications/${application}/enablement/quotes/`),
    enabled: !!application,
    ...options,
  });
};
