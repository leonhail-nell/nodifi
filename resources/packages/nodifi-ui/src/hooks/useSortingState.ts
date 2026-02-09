import { type SortingState } from '@tanstack/react-table';
import { useCallback, useMemo } from 'react';

type SortOrder = 'asc' | 'desc';

/**
 * Bridges nuqs sort/order query state with TanStack Table's SortingState.
 *
 * Converts between the flat `sort`/`order` URL params and the array-based
 * `SortingState` that TanStack Table expects, handling both direct values
 * and updater functions.
 */
export const useSortingState = (
  sort: string | null,
  order: SortOrder | null,
  setFilters: (values: { sort: string | null; order: SortOrder | null }) => void
) => {
  const sorting: SortingState = useMemo(() => {
    if (!sort || !order) {
      return [];
    }

    return [{ id: sort, desc: order === 'desc' }];
  }, [sort, order]);

  const onSortingChange = useCallback(
    (updaterOrValue: SortingState | ((prev: SortingState) => SortingState)) => {
      const newSorting = typeof updaterOrValue === 'function' ? updaterOrValue(sorting) : updaterOrValue;

      if (newSorting.length === 0) {
        setFilters({ sort: null, order: null });
      } else {
        setFilters({
          sort: newSorting[0].id,
          order: newSorting[0].desc ? 'desc' : 'asc',
        });
      }
    },
    [sorting, setFilters]
  );

  return { sorting, onSortingChange };
};
