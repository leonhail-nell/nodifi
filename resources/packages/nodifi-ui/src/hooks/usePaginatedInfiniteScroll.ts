import { InfiniteData, UseInfiniteQueryOptions, useInfiniteQuery } from '@tanstack/react-query';
import { useMemo } from 'react';
import { Paginator } from '../types';

export function usePaginatedInfiniteScroll<TData = unknown>(
  options: Omit<
    UseInfiniteQueryOptions<Paginator<TData>, Error, InfiniteData<Paginator<TData>>, readonly unknown[], unknown>,
    'getNextPageParam' | 'getPreviousPageParam'
  >
) {
  const infiniteQuery = useInfiniteQuery<
    Paginator<TData>,
    Error,
    InfiniteData<Paginator<TData>>,
    readonly unknown[],
    unknown
  >({
    getNextPageParam: (lastPage) =>
      lastPage && lastPage.meta?.current_page !== lastPage.meta?.last_page
        ? (lastPage.meta?.current_page ?? 0) + 1
        : undefined,
    ...options,
  });

  const total = useMemo(() => {
    return infiniteQuery.data?.pages[0]?.meta?.total ?? 0;
  }, [infiniteQuery.data]);

  const items = useMemo(() => {
    return infiniteQuery.data?.pages.map((group: Paginator<TData>) => group?.data ?? [])?.flat() ?? [];
  }, [infiniteQuery.data]);

  return {
    ...infiniteQuery,
    total,
    items,
  };
}
