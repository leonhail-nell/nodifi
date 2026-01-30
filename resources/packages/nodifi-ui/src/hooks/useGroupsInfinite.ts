import { clientApi } from '@nodifi/client-api';
import { keepPreviousData } from '@tanstack/react-query';
import { usePaginatedInfiniteScroll } from './usePaginatedInfiniteScroll';

interface UseGroupsInfiniteParams {
  filters?: string;
  rowsPerPage?: number;
}

export const useGroupsInfinite = ({ filters = '', rowsPerPage = 20 }: UseGroupsInfiniteParams) => {
  return usePaginatedInfiniteScroll<App.Crm.Collections.Data.Responses.CollectionRowData>({
    queryKey: ['groups-infinite', filters, rowsPerPage],
    queryFn: async ({ pageParam }) => {
      return await clientApi.get('groups' + filters, {
        page: pageParam,
        per_page: rowsPerPage,
      });
    },
    initialPageParam: 1,
    placeholderData: keepPreviousData,
    staleTime: 0,
  });
};
