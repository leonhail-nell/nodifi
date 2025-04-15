import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';
import { transformQuote } from '../../utils';

export const useGetQuote = (
  id?: string,
  options: { enabled?: boolean; useErrorBoundary?: boolean } = { enabled: true, useErrorBoundary: false }
) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['quotes', id],
    queryFn: () => client.get<App.Data.Quotes.QuoteSettingDetailedData, unknown>(`quotes/${id}`),
    enabled: !!id && !!(options.enabled ?? true),
    select: (data) => transformQuote(data),
    keepPreviousData: true,
    useErrorBoundary: options.useErrorBoundary,
  });
};
