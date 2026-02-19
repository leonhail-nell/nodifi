import { clientApi } from '@nodifi/client-api';
import { keepPreviousData } from '@tanstack/react-query';
import { usePaginatedInfiniteScroll } from './usePaginatedInfiniteScroll';

export const useGetIntroducerApplicableOrganisationsInfinite = (
  individual?: string,
  filter?: string,
  perPage: number = 100,
  options?: { throwOnError: boolean }
) => {
  return usePaginatedInfiniteScroll<App.Crm.Organisations.Data.Responses.ApplicableEntityData>({
    queryKey: ['individuals', individual, 'introducers', 'applicable-organisations', { filter, perPage }],
    queryFn: ({ pageParam }) =>
      clientApi.get(`individuals/${individual}/introducers/applicable-organisations`, {
        page: pageParam,
        filter,
        per_page: perPage,
      }),
    initialPageParam: 1,
    enabled: !!individual,
    placeholderData: keepPreviousData,
    ...options,
  });
};
