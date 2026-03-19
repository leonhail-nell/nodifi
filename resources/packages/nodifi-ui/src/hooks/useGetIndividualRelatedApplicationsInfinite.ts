import { clientApi } from '@nodifi/client-api';
import { keepPreviousData } from '@tanstack/react-query';
import { usePaginatedInfiniteScroll } from './usePaginatedInfiniteScroll';

interface UseGetIndividualRelatedApplicationsInfiniteParams {
  individual: string;
  filters?: string;
  rowsPerPage?: number;
}

export const useGetIndividualRelatedApplicationsInfinite = ({
  individual,
  filters,
  rowsPerPage = 50,
}: UseGetIndividualRelatedApplicationsInfiniteParams) => {
  return usePaginatedInfiniteScroll<App.Crm.Data.Responses.RelatedApplicationRowData>({
    queryKey: ['individuals', individual, 'related-applications-infinite', filters, rowsPerPage],
    queryFn: async ({ pageParam }) => {
      return await clientApi.get(`individuals/${individual}/related-applications` + filters, {
        page: pageParam,
        per_page: rowsPerPage,
      });
    },
    initialPageParam: 1,
    placeholderData: keepPreviousData,
    staleTime: 0,
  });
};
