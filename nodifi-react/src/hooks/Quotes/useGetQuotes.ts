import { useHttpClientContext } from '@/providers';
import { usePaginatedInfiniteScroll } from '../common/usePaginatedInfiniteScroll';

export interface UseGetQuotesParams {
  filter?: string;
  template?: 1 | 0;
  rowsPerPage?: number;
}

export const useGetQuotes = ({ filter, template, rowsPerPage }: UseGetQuotesParams) => {
  const { client } = useHttpClientContext();

  return usePaginatedInfiniteScroll<App.Data.Quotes.QuoteSettingData>({
    queryKey: ['useInfiniteQuotes', filter, template, rowsPerPage],
    queryFn: ({ pageParam = 1 }) => client.get('quotes', { page: pageParam, filter, template, rowsPerPage }),
  });
};
