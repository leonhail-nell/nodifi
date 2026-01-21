import { clientApi } from '@nodifi/client-api';
import { keepPreviousData, useInfiniteQuery } from '@tanstack/react-query';
import { Paginator } from '../../types';

interface UseApplicationsInfiniteParams {
  filters?: Record<string, string | string[] | boolean | null>;
  search?: string;
  rowsPerPage?: number;
}

export const useApplicationsInfinite = ({ filters = {}, search, rowsPerPage = 20 }: UseApplicationsInfiniteParams) => {
  return useInfiniteQuery<Paginator<App.Data.Applications.ApplicationRowData>>({
    queryKey: ['applications-infinite', filters, search, rowsPerPage],
    queryFn: async ({ pageParam }) => {
      return await clientApi.get('applications', {
        ...filters,
        search,
        page: pageParam,
        per_page: rowsPerPage,
      });
    },
    initialPageParam: 1,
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
