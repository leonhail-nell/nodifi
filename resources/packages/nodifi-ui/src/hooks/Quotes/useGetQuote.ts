import { useHttpClientContext } from '@/providers';
import { transformQuote } from '@/utils';
import { useQuery } from '@tanstack/react-query';

export const useGetQuote = (
  id?: string,
  options: { enabled?: boolean; useErrorBoundary?: boolean } = { enabled: true, useErrorBoundary: false }
) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['useGetQuote', id],
    queryFn: () => client.get<App.Data.Quotes.QuoteSettingDetailedData, unknown>(`quotes/${id}`),
    enabled: !!id && !!(options.enabled ?? true),
    select: (data) => transformQuote(data),
    keepPreviousData: true,
    useErrorBoundary: options.useErrorBoundary,
  });
};
