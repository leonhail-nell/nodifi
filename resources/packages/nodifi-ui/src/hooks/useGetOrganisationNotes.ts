import { clientApi } from '@nodifi/client-api';
import { usePaginatedInfiniteScroll } from './usePaginatedInfiniteScroll';

export const useGetOrganisationNotes = (
  organisation: string,
  perPage: number = 20,
  options?: { throwOnError: boolean }
) => {
  return usePaginatedInfiniteScroll<App.Crm.Data.Responses.NoteData>({
    queryKey: ['organisations', organisation, 'notes', perPage],
    queryFn: ({ pageParam }) =>
      clientApi.get(`organisations/${organisation}/notes`, {
        page: pageParam,
        per_page: perPage,
      }),
    initialPageParam: 1,
    ...options,
  });
};
