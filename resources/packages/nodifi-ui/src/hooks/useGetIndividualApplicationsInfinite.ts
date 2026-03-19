import { clientApi } from '@nodifi/client-api';
import { keepPreviousData } from '@tanstack/react-query';
import { usePaginatedInfiniteScroll } from './usePaginatedInfiniteScroll';

interface UseGetIndividualApplicationsInfiniteParams {
  individual: string;
  filters?: string;
  rowsPerPage?: number;
}

export const useGetIndividualApplicationsInfinite = ({
  individual,
  filters,
  rowsPerPage = 50,
}: UseGetIndividualApplicationsInfiniteParams) => {
  return usePaginatedInfiniteScroll<App.Crm.Data.Responses.ApplicationRowData>({
    queryKey: ['individuals', individual, 'applications-infinite', filters, rowsPerPage],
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
