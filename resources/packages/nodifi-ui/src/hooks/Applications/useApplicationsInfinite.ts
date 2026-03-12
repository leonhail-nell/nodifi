import { clientApi } from '@nodifi/client-api';
import { TypeOfCrmDealsEnumDealListView } from '@nodifi/types';
import { keepPreviousData } from '@tanstack/react-query';
import { usePaginatedInfiniteScroll } from '../usePaginatedInfiniteScroll';

interface UseApplicationsInfiniteParams {
  filters?: string;
  rowsPerPage?: number;
  view?: TypeOfCrmDealsEnumDealListView;
}

export const useApplicationsInfinite = ({ view, filters = '', rowsPerPage = 20 }: UseApplicationsInfiniteParams) => {
  return usePaginatedInfiniteScroll<App.Data.Applications.ApplicationRowData>({
    queryKey: ['applications-infinite', filters, rowsPerPage, view],
    queryFn: async ({ pageParam }) => {
      return await clientApi.get('applications' + filters, {
        page: pageParam,
        per_page: rowsPerPage,
        view,
      });
    },
    initialPageParam: 1,
    placeholderData: keepPreviousData,
    staleTime: 0,
  });
};
