import { clientApi } from '@nodifi/client-api';
import { usePaginatedInfiniteScroll } from './usePaginatedInfiniteScroll';

export const useGetIndividualNotes = (
  individual: string,
  perPage: number = 20,
  options?: { throwOnError: boolean }
) => {
  return usePaginatedInfiniteScroll<App.Crm.Data.Responses.NoteData>({
    queryKey: ['individuals', individual, 'notes', perPage],
    queryFn: ({ pageParam }) =>
      clientApi.get(`individuals/${individual}/notes`, {
        page: pageParam,
        per_page: perPage,
      }),
    initialPageParam: 1,
    ...options,
  });
};
