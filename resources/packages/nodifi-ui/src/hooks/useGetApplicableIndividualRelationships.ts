import { clientApi } from '@nodifi/client-api';
import { usePaginatedInfiniteScroll } from './usePaginatedInfiniteScroll';

export const useGetApplicableIndividualRelationships = (
  individual?: string,
  filter?: string,
  entityType?: string | null,
  perPage: number = 100,
  options?: { throwOnError: boolean }
) => {
  return usePaginatedInfiniteScroll<App.Crm.Organisations.Data.Responses.ApplicableRelationshipData>({
    queryKey: ['individuals', individual, 'relationships', 'applicable', { filter, entityType, perPage }],
    queryFn: ({ pageParam }) =>
      clientApi.get(`individuals/${individual}/relationships/applicable-relationships`, {
        filter,
        page: pageParam,
        per_page: perPage,
        entityType,
      }),
    initialPageParam: 1,
    enabled: !!individual,
    ...options,
  });
};
