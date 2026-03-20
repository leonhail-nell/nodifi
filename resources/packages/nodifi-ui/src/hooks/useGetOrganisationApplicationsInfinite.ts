import { clientApi } from '@nodifi/client-api';
import { keepPreviousData } from '@tanstack/react-query';
import { usePaginatedInfiniteScroll } from './usePaginatedInfiniteScroll';

interface UseGetOrganisationApplicationsInfiniteParams {
  organisation: string;
  filters?: string;
  rowsPerPage?: number;
}

export const useGetOrganisationApplicationsInfinite = ({
  organisation,
  filters,
  rowsPerPage = 50,
}: UseGetOrganisationApplicationsInfiniteParams) => {
  return usePaginatedInfiniteScroll<App.Crm.Data.Responses.ApplicationRowData>({
    queryKey: ['organisations', organisation, 'applications-infinite', filters, rowsPerPage],
    queryFn: async ({ pageParam }) => {
      return await clientApi.get(`organisations/${organisation}/applications` + filters, {
        page: pageParam,
        per_page: rowsPerPage,
      });
    },

    initialPageParam: 1,
    placeholderData: keepPreviousData,
    staleTime: 0,
  });
};
