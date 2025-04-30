import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';
import { transformQuote } from '../../utils';

export const useGetQuote = (
  id?: string,
  options: { enabled?: boolean; useErrorBoundary?: boolean } = { enabled: true, useErrorBoundary: false }
) => {
  return useQuery({
    queryKey: ['quotes', id],
    queryFn: () => clientApi.get<App.Data.Quotes.QuoteSettingDetailedData, unknown>(`quotes/${id}`),
    enabled: !!id && !!(options.enabled ?? true),
    select: (data) => transformQuote(data),
    keepPreviousData: true,
    useErrorBoundary: options.useErrorBoundary,
  });
};
