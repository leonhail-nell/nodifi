import { clientApi } from '@nodifi/client-api';
import { usePaginatedInfiniteScroll } from './usePaginatedInfiniteScroll';

export const useGetDealNotes = (deal: string, perPage: number = 20, options?: { throwOnError: boolean }) => {
  return usePaginatedInfiniteScroll<App.Crm.Data.Responses.NoteData>({
    queryKey: ['deals', deal, 'notes', perPage],
    queryFn: ({ pageParam }) =>
      clientApi.get(`deals/${deal}/notes`, {
        page: pageParam,
        per_page: perPage,
      }),
    initialPageParam: 1,
    ...options,
  });
};
