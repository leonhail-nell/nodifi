import { clientApi } from '@nodifi/client-api';
import { keepPreviousData, useInfiniteQuery } from '@tanstack/react-query';
import { Paginator } from '../types';

interface UseGroupsInfiniteParams {
  filters?: Record<string, string | string[] | boolean | null> | string;
  rowsPerPage?: number;
}

export const useGroupsInfinite = ({ filters = {}, rowsPerPage = 20 }: UseGroupsInfiniteParams) => {
  return useInfiniteQuery<Paginator<App.Crm.Collections.Data.Responses.CollectionRowData>>({
    queryKey: ['groups-infinite', filters, rowsPerPage],
    queryFn: async ({ pageParam }) => {
      return await clientApi.get(`groups` + filters, {
        page: pageParam,
        per_page: rowsPerPage,
      });
    },
    initialPageParam: 1,
    placeholderData: keepPreviousData,
    staleTime: 0,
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
