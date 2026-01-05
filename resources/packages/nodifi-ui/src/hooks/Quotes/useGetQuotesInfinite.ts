import { clientApi } from '@nodifi/client-api';
import { keepPreviousData, useInfiniteQuery } from '@tanstack/react-query';
import { Paginator } from '../../types';

interface useGetQuotesInfiniteParams {
  filter?: string;
  rowsPerPage?: number;
}

export const useGetQuotesInfinite = ({ filter, rowsPerPage = 10 }: useGetQuotesInfiniteParams) => {
  return useInfiniteQuery<Paginator<App.Quotes.Data.StandaloneQuoteIndexData>>({
    queryKey: ['quotes-infinite', filter, rowsPerPage],
    queryFn: async ({ pageParam }) => {
      return await clientApi.get('standalone-quotes', {
        filter,
        page: pageParam,
        per_page: rowsPerPage,
      });
    },
    initialPageParam: 0,
    placeholderData: keepPreviousData,
    getNextPageParam: (lastPage) => {
      if (!lastPage.meta) return undefined;

      const { current_page, last_page } = lastPage.meta;

      if (current_page < last_page) {
        return current_page + 1;
      }

      return undefined;
    },
  });
};
