import { clientApi } from '@nodifi/client-api';
import { keepPreviousData } from '@tanstack/react-query';
import { usePaginatedInfiniteScroll } from '../usePaginatedInfiniteScroll';

interface UseOrganisationsInfiniteParams {
  filters?: string;
  rowsPerPage?: number;
}

export const useOrganisationsInfinite = ({ filters = '', rowsPerPage = 20 }: UseOrganisationsInfiniteParams) => {
  return usePaginatedInfiniteScroll<App.Crm.Organisations.Data.Responses.OrganisationRowData>({
    queryKey: ['organisations-infinite', filters, rowsPerPage],
    queryFn: async ({ pageParam }) => {
      return await clientApi.get('organisations' + filters, {
        page: pageParam,
        per_page: rowsPerPage,
      });
    },
    initialPageParam: 1,
    placeholderData: keepPreviousData,
    staleTime: 0,
  });
};
