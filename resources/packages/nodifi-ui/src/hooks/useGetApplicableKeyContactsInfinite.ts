import { clientApi } from '@nodifi/client-api';
import { usePaginatedInfiniteScroll } from './usePaginatedInfiniteScroll';

interface useGetApplicableKeyContactsInfiniteParams {
  organisation?: string;
  filter?: string;
  rowsPerPage?: number;
}

export const useGetApplicableKeyContactsInfinite = ({
  organisation,
  filter = '',
  rowsPerPage = 50,
}: useGetApplicableKeyContactsInfiniteParams) => {
  return usePaginatedInfiniteScroll<App.Crm.Organisations.Data.Responses.ApplicableEntityData>({
    queryKey: ['applicable-key-contacts-infinite', organisation, filter, rowsPerPage],
    queryFn: async ({ pageParam }) => {
      return await clientApi.get(`organisations/${organisation}/home/applicable-key-contacts`, {
        page: pageParam,
        per_page: rowsPerPage,
        filter,
      });
    },
    initialPageParam: 1,
    enabled: !!organisation,
  });
};
