import { clientApi } from '@nodifi/client-api';
import { usePaginatedInfiniteScroll } from './usePaginatedInfiniteScroll';

export const useGetApplicableOrganisationRelationships = (
  organisation?: string,
  filter?: string,
  entityType?: string | null,
  perPage: number = 100,
  options?: { throwOnError: boolean }
) => {
  return usePaginatedInfiniteScroll<App.Crm.Organisations.Data.Responses.ApplicableRelationshipData>({
    queryKey: ['organisations', organisation, 'relationships', 'applicable', { filter, entityType, perPage }],
    queryFn: ({ pageParam }) =>
      clientApi.get(`organisations/${organisation}/relationships/applicable-relationships`, {
        filter,
        page: pageParam,
        per_page: perPage,
        entityType,
      }),
    initialPageParam: 1,
    enabled: !!organisation,
    ...options,
  });
};
