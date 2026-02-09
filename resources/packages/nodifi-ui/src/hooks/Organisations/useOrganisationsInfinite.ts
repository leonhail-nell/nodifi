import { clientApi } from '@nodifi/client-api';
import { TypeOfCrmEnumsListViewOption } from '@nodifi/types';
import { keepPreviousData } from '@tanstack/react-query';
import { usePaginatedInfiniteScroll } from '../usePaginatedInfiniteScroll';

interface UseOrganisationsInfiniteParams {
  filters?: string;
  rowsPerPage?: number;
  view?: TypeOfCrmEnumsListViewOption;
}

export const useOrganisationsInfinite = ({ filters = '', rowsPerPage = 20, view }: UseOrganisationsInfiniteParams) => {
  return usePaginatedInfiniteScroll<App.Crm.Organisations.Data.Responses.OrganisationRowData>({
    queryKey: ['organisations-infinite', filters, rowsPerPage, view],
    queryFn: async ({ pageParam }) => {
      return await clientApi.get('organisations' + filters, {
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
