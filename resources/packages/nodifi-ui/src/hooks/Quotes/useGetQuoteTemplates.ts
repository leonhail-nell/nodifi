import { clientApi } from '@nodifi/client-api';
import { usePaginatedInfiniteScroll } from '../usePaginatedInfiniteScroll';

interface UseGetQuotesParams {
  filter?: string;
  user?: string;
  template?: 1 | 0;
  rowsPerPage?: number;
}

export const useGetQuoteTemplates = ({ filter, user, template, rowsPerPage }: UseGetQuotesParams) => {
  return usePaginatedInfiniteScroll<App.Data.Quotes.QuoteSettingData>({
    queryKey: ['quotes-templates', filter, user, template, rowsPerPage],
    queryFn: ({ pageParam }) => clientApi.get('quotes', { page: pageParam, filter, user, template, rowsPerPage }),
    initialPageParam: 1,
  });
};
