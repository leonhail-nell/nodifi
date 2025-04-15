import { QueryKey, useQuery } from '@tanstack/react-query';
import { useMemo } from 'react';
import { useHttpClientContext } from '../providers/HttpClientProvider';
import { Paginator } from '../types';

export function usePaginated<TData>(
  path: string,
  queryKey: QueryKey,
  page: number = 1,
  rows: number = 10,
  options?: { useErrorBoundary: boolean }
) {
  const { client } = useHttpClientContext();

  const query = useQuery<Paginator<TData>>({
    keepPreviousData: true,
    queryKey,
    queryFn: () => {
      const params = new URLSearchParams();
      params.set('page', page.toString());
      params.set('per_page', rows.toString());

      const finalPath = (path.includes('?') ? path + '&' : path + '?') + params.toString();

      return client.get(finalPath);
    },
    ...options,
  });

  const total = useMemo((): number => {
    return query.data?.meta?.total ?? 0;
  }, [query.data]);

  const perPage = useMemo((): number => {
    return query?.data?.meta?.per_page ?? 10;
  }, [query.data]);

  const hasNextPage = useMemo((): boolean => {
    return (query?.data?.meta?.current_page ?? 0) < (query?.data?.meta?.last_page ?? 0);
  }, [query.data]);

  const hasPreviousPage = useMemo((): boolean => {
    return (query?.data?.meta?.current_page ?? 0) > 1;
  }, [query.data]);

  return {
    ...query,
    total,
    perPage,
    hasNextPage,
    hasPreviousPage,
  };
}
