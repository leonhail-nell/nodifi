import { clientApi } from '@nodifi/client-api';
import { keepPreviousData } from '@tanstack/react-query';
import { usePaginatedInfiniteScroll } from './usePaginatedInfiniteScroll';

interface UseGetOrganisationApplicationsInfiniteParams {
  organisation: string;
  filters?: string;
  rowsPerPage?: number;
  enabled?: boolean;
}

export const useGetOrganisationApplicationsInfinite = ({
  organisation,
  filters,
  rowsPerPage = 50,
  enabled = true,
}: UseGetOrganisationApplicationsInfiniteParams) => {
  return usePaginatedInfiniteScroll<App.Crm.Data.Responses.ApplicationRowData>({
    queryKey: ['organisations', organisation, 'applications-infinite', filters, rowsPerPage],
    enabled,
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
