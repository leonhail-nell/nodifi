import { clientApi } from '@nodifi/client-api';
import { keepPreviousData, useQuery } from '@tanstack/react-query';
import { useMemo } from 'react';

export const usePaginatedIndividualSmsList = (
  individualId?: string,
  rowsPerPage: number = 40,
  page: number = 1,
  options?: { throwOnError: boolean }
) => {
  const query = useQuery<App.SMS.Data.Responses.SmsListData>({
    queryKey: ['individuals', individualId, 'sms', 'messages', rowsPerPage, page],
    queryFn: () => {
      const params = new URLSearchParams();
      params.set('page', page.toString());
      params.set('per_page', rowsPerPage.toString());

      return clientApi.get(`individuals/${individualId}/sms?${params.toString()}`);
    },
    enabled: !!individualId,
    placeholderData: keepPreviousData,
    refetchInterval: (query) => {
      if (query.state.data?.hasMessageSending) {
        return 5000;
      }
      return false;
    },
    refetchIntervalInBackground: true,
    ...options,
  });

  const paginatedMessages = useMemo(() => {
    return query.data?.messages;
  }, [query.data?.messages]);

  const total = useMemo((): number => {
    return paginatedMessages?.meta?.total ?? 0;
  }, [paginatedMessages]);

  const perPage = useMemo((): number => {
    return paginatedMessages?.meta?.per_page ?? 40;
  }, [paginatedMessages]);

  const hasNextPage = useMemo((): boolean => {
    return (paginatedMessages?.meta?.current_page ?? 0) < (paginatedMessages?.meta?.last_page ?? 0);
  }, [paginatedMessages]);

  return {
    ...query,
    total,
    perPage,
    hasNextPage,
  };
};
