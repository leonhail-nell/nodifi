import { clientApi } from '@nodifi/client-api';
import { keepPreviousData } from '@tanstack/react-query';
import { usePaginatedInfiniteScroll } from './usePaginatedInfiniteScroll';

interface UseGetIntroducerApplicationsInfiniteParams {
  individual: string;
  introducer: string;
  filters?: string;
  rowsPerPage?: number;
  enabled?: boolean;
}

export const useGetIntroducerApplicationsInfinite = ({
  individual,
  introducer,
  filters,
  rowsPerPage = 50,
  enabled = true,
}: UseGetIntroducerApplicationsInfiniteParams) => {
  return usePaginatedInfiniteScroll<App.Crm.Data.Responses.ApplicationRowData>({
    queryKey: ['individuals', individual, 'introducers', introducer, 'applications-infinite', filters, rowsPerPage],
    enabled,
    queryFn: async ({ pageParam }) => {
      return await clientApi.get(`individuals/${individual}/introducers/${introducer}/applications` + filters, {
        page: pageParam,
        per_page: rowsPerPage,
      });
    },

    initialPageParam: 1,
    placeholderData: keepPreviousData,
    staleTime: 0,
  });
};
