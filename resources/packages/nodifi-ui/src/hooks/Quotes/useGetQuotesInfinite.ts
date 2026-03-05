import { clientApi } from '@nodifi/client-api';
import { keepPreviousData } from '@tanstack/react-query';
import { usePaginatedInfiniteScroll } from '../usePaginatedInfiniteScroll';

interface useGetQuotesInfiniteParams {
  filter?: string;
  rowsPerPage?: number;
}

export const useGetQuotesInfinite = ({ filter = '', rowsPerPage = 20 }: useGetQuotesInfiniteParams) => {
  return usePaginatedInfiniteScroll<App.Quotes.Data.StandaloneQuoteIndexData>({
    queryKey: ['quotes-infinite', filter, rowsPerPage],
    queryFn: async ({ pageParam }) => {
      return await clientApi.get('standalone-quotes', {
        filter,
        page: pageParam,
        per_page: rowsPerPage,
      });
    },
    initialPageParam: 1,
    placeholderData: keepPreviousData,
    staleTime: 0,
  });
};
