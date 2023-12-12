import { useHttpClientContext } from '@/providers';
import { Paginator } from '@/types';
import { useQuery } from '@tanstack/react-query';

export type UseQuotesParams = {
  template?: 1 | 0;
  rowsPerPage?: number;
};

export const useGetQuotes = (params?: UseQuotesParams) => {
  const { client } = useHttpClientContext();

  return useQuery<Paginator<App.Data.Quotes.QuoteSettingData>>({
    queryKey: ['useGetQuotes', params],
    queryFn: () => client.get(`quotes`, params),
  });
};
