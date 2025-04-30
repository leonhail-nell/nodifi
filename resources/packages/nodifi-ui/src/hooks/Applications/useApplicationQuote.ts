import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useApplicationQuote = (application?: string, quote?: string, options?: { useErrorBoundary: boolean }) => {
  return useQuery<App.Enablement.Quotes.Data.Responses.ApplicationQuoteData>({
    queryKey: ['applications', application, 'enablement', 'quotes', quote],
    queryFn: () => clientApi.get(`applications/${application}/enablement/quotes/${quote}`),
    enabled: !!application && !!quote,
    ...options,
  });
};
