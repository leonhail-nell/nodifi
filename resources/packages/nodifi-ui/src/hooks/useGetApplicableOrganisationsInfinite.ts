import { clientApi } from '@nodifi/client-api';
import { keepPreviousData } from '@tanstack/react-query';
import { GetApplicableEntitySchemaType } from '../schemas/GetApplicableEntity.schema';
import { usePaginatedInfiniteScroll } from './usePaginatedInfiniteScroll';

export const useGetApplicableOrganisationsInfinite = (
  organisation: string,
  data?: GetApplicableEntitySchemaType,
  enabled: boolean = false,
  perPage: number = 100,
  options?: { throwOnError: boolean }
) => {
  return usePaginatedInfiniteScroll<App.Crm.Organisations.Data.Responses.ApplicableEntityData>({
    queryKey: ['organisations', organisation, 'entity-structure', 'applicable-organisations-infinite', data, perPage],
    queryFn: ({ pageParam }) =>
      clientApi.get(`organisations/${organisation}/entity-structure/applicable-organisations`, {
        ...data,
        page: pageParam,
        per_page: perPage,
      }),
    initialPageParam: 1,
    enabled: !!organisation && enabled,
    placeholderData: keepPreviousData,
    ...options,
  });
};
