import { clientApi } from '@nodifi/client-api';
import { keepPreviousData } from '@tanstack/react-query';
import { usePaginatedInfiniteScroll } from './usePaginatedInfiniteScroll';

interface UseGetOrganisationRelatedApplicationsInfiniteParams {
  organisation: string;
  filters?: string;
  rowsPerPage?: number;
}

export const useGetOrganisationRelatedApplicationsInfinite = ({
  organisation,
  filters,
  rowsPerPage = 50,
}: UseGetOrganisationRelatedApplicationsInfiniteParams) => {
  return usePaginatedInfiniteScroll<App.Crm.Data.Responses.RelatedApplicationRowData>({
    queryKey: ['organisations', organisation, 'related-applications-infinite', filters, rowsPerPage],
    queryFn: async ({ pageParam }) => {
      return await clientApi.get(`organisations/${organisation}/related-applications` + filters, {
        page: pageParam,
        per_page: rowsPerPage,
      });
    },
    initialPageParam: 1,
    placeholderData: keepPreviousData,
    staleTime: 0,
  });
};
