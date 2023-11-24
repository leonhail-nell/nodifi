import { useHttpClientContext } from '@/providers';
import { transformQuote } from '@/utils';
import { useQuery } from '@tanstack/react-query';

export const useGetQuote = (id?: number) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['useGetQuote', id],
    queryFn: () => client.get<App.Data.Quotes.QuoteSettingDetailedData, unknown>(`quotes/${id}`),
    enabled: !!id,
    select: (data) => transformQuote(data),
    keepPreviousData: true,
  });
};
