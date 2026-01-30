import { clientApi } from '@nodifi/client-api';
import { keepPreviousData } from '@tanstack/react-query';
import { usePaginatedInfiniteScroll } from '../usePaginatedInfiniteScroll';

export type IndividualView = 'all' | 'recently_viewed';

interface UseIndividualsInfiniteParams {
  filters?: string;
  rowsPerPage?: number;
}

export const useIndividualsInfinite = ({ filters = '', rowsPerPage = 20 }: UseIndividualsInfiniteParams) => {
  return usePaginatedInfiniteScroll<App.Crm.Individuals.Data.Responses.IndividualRowData>({
    queryKey: ['individuals-infinite', filters, rowsPerPage],
    queryFn: async ({ pageParam }) => {
      return await clientApi.get('individuals' + filters, {
        page: pageParam,
        per_page: rowsPerPage,
      });
    },
    initialPageParam: 1,
    placeholderData: keepPreviousData,
    staleTime: 0,
  });
};
