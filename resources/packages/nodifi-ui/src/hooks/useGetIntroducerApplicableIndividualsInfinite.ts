import { clientApi } from '@nodifi/client-api';
import { keepPreviousData } from '@tanstack/react-query';
import { usePaginatedInfiniteScroll } from './usePaginatedInfiniteScroll';

export const useGetIntroducerApplicableIndividualsInfinite = (
  organisation?: string,
  filter?: string,
  perPage: number = 100,
  options?: { throwOnError: boolean }
) => {
  return usePaginatedInfiniteScroll<App.Crm.Organisations.Data.Responses.ApplicableEntityData>({
    queryKey: ['organisations', organisation, 'introducers', 'applicable-individuals', { filter, perPage }],
    queryFn: ({ pageParam }) =>
      clientApi.get(`organisations/${organisation}/introducers/applicable-individuals`, {
        page: pageParam,
        filter,
        per_page: perPage,
      }),
    initialPageParam: 1,
    enabled: !!organisation,
    placeholderData: keepPreviousData,
    ...options,
  });
};
