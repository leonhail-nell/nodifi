import { clientApi } from '@nodifi/client-api';
import { keepPreviousData, useInfiniteQuery } from '@tanstack/react-query';
import { Paginator } from '../../types';

export type ApplicationView = 'all' | 'recently_viewed';

interface UseApplicationsInfiniteParams {
  filters?: Record<string, string | string[] | boolean | null> | string;
  rowsPerPage?: number;
  view?: ApplicationView;
}

export const useApplicationsInfinite = ({ view, filters = {}, rowsPerPage = 20 }: UseApplicationsInfiniteParams) => {
  return useInfiniteQuery<Paginator<App.Data.Applications.ApplicationRowData>>({
    queryKey: ['applications-infinite', filters, rowsPerPage, view],
    queryFn: async ({ pageParam }) => {
      return await clientApi.get(`applications` + filters, {
        page: pageParam,
        per_page: rowsPerPage,
        view,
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
