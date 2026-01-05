import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useApplicationQuotes = (application?: string, options?: { throwOnError: boolean }) => {
  return useQuery<App.Enablement.Quotes.Data.Responses.ApplicationQuoteIndexData[]>({
    queryKey: ['applications', application, 'enablement', 'quotes'],
    queryFn: () => clientApi.get(`applications/${application}/enablement/quotes/`),
    enabled: !!application,
    ...options,
  });
};
