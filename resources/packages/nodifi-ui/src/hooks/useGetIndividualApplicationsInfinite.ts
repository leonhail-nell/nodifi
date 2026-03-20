import { clientApi } from '@nodifi/client-api';
import { keepPreviousData } from '@tanstack/react-query';
import { usePaginatedInfiniteScroll } from './usePaginatedInfiniteScroll';

interface UseGetIndividualApplicationsInfiniteParams {
  individual: string;
  filters?: string;
  rowsPerPage?: number;
  enabled?: boolean;
}

export const useGetIndividualApplicationsInfinite = ({
  individual,
  filters,
  rowsPerPage = 50,
  enabled = true,
}: UseGetIndividualApplicationsInfiniteParams) => {
  return usePaginatedInfiniteScroll<App.Crm.Data.Responses.ApplicationRowData>({
    queryKey: ['individuals', individual, 'applications-infinite', filters, rowsPerPage],
    enabled,
    queryFn: async ({ pageParam }) => {
      return await clientApi.get(`individuals/${individual}/applications` + filters, {
        page: pageParam,
        per_page: rowsPerPage,
      });
    },

    initialPageParam: 1,
    placeholderData: keepPreviousData,
    staleTime: 0,
  });
};
