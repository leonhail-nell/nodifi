import { clientApi } from '@nodifi/client-api';
import { keepPreviousData, useInfiniteQuery } from '@tanstack/react-query';
import { Paginator } from '../../types';

export type IndividualView = 'all' | 'recently_viewed';

interface UseIndividualsInfiniteParams {
  filters?: Record<string, string | string[] | boolean | null> | string;
  rowsPerPage?: number;
}

export const useIndividualsInfinite = ({ filters = {}, rowsPerPage = 20 }: UseIndividualsInfiniteParams) => {
  return useInfiniteQuery<Paginator<App.Crm.Individuals.Data.Responses.IndividualRowData>>({
    queryKey: ['individuals-infinite', filters, rowsPerPage],
    queryFn: async ({ pageParam }) => {
      return await clientApi.get(`individuals` + filters, {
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
