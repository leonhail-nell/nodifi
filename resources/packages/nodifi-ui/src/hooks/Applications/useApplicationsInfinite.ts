import { clientApi } from '@nodifi/client-api';
import { keepPreviousData, useInfiniteQuery } from '@tanstack/react-query';
import { Paginator } from '../../types';

export type ApplicationView = 'all' | 'recently_viewed';

interface UseApplicationsInfiniteParams {
  filters?: Record<string, string | string[] | boolean | null>;
  search?: string;
  rowsPerPage?: number;
  view?: ApplicationView;
}

export const useApplicationsInfinite = ({
  filters = {},
  search,
  rowsPerPage = 20,
  view,
}: UseApplicationsInfiniteParams) => {
  return useInfiniteQuery<Paginator<App.Data.Applications.ApplicationRowData>>({
    queryKey: ['applications-infinite', filters, search, rowsPerPage, view],
    queryFn: async ({ pageParam }) => {
      return await clientApi.get('applications', {
        ...filters,
        search,
        view,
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
