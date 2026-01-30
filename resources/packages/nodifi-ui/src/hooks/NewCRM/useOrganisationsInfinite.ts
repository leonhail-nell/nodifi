import { clientApi } from '@nodifi/client-api';
import { keepPreviousData, useInfiniteQuery } from '@tanstack/react-query';
import { Paginator } from '../../types';

interface UseOrganisationsInfiniteParams {
  filters?: Record<string, string | string[] | boolean | null> | string;
  rowsPerPage?: number;
}

export const useOrganisationsInfinite = ({ filters = {}, rowsPerPage = 20 }: UseOrganisationsInfiniteParams) => {
  return useInfiniteQuery<Paginator<App.Crm.Organisations.Data.Responses.OrganisationRowData>>({
    queryKey: ['organisations-infinite', filters, rowsPerPage],
    queryFn: async ({ pageParam }) => {
      return await clientApi.get(`organisations` + filters, {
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
