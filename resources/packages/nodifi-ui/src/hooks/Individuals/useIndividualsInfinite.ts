import { clientApi } from '@nodifi/client-api';
import { TypeOfCrmEnumsListViewOption } from '@nodifi/types';
import { keepPreviousData } from '@tanstack/react-query';
import { usePaginatedInfiniteScroll } from '../usePaginatedInfiniteScroll';

interface UseIndividualsInfiniteParams {
  filters?: string;
  rowsPerPage?: number;
  view?: TypeOfCrmEnumsListViewOption;
}

export const useIndividualsInfinite = ({ filters = '', rowsPerPage = 20, view }: UseIndividualsInfiniteParams) => {
  return usePaginatedInfiniteScroll<App.Crm.Individuals.Data.Responses.IndividualRowData>({
    queryKey: ['individuals-infinite', filters, rowsPerPage, view],
    queryFn: async ({ pageParam }) => {
      return await clientApi.get('individuals' + filters, {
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
