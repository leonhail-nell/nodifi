import { useInertiaReloads } from '@/Composables';
import type { DataTablePageEvent, DataTableSortEvent } from 'primevue/datatable';
import type { Ref, UnwrapRef } from 'vue';

type PageData = {
  page: number;
  sort?: string;
  order?: number;
};

interface UsePaginatedReloads<T> {
  data: Ref<UnwrapRef<T & PageData>>;
  reload: (only: string[], after?: () => void) => void;
  onPageChanged: (event: DataTablePageEvent) => void;
  onSortChanged: (event: DataTableSortEvent) => void;
}

export function usePaginatedReloads<T extends Record<string, string | number | undefined>>(
  prop: string,
  defaultData: T
): UsePaginatedReloads<T> {
  const { reload, data } = useInertiaReloads<T & PageData>({
    ...defaultData,
    page: 1,
    sort: undefined,
    order: -1,
  });

  function onPageChanged(event: DataTablePageEvent) {
    data.value.page = event.page + 1;

    reload([prop]);
  }

  function onSortChanged(event: DataTableSortEvent) {
    data.value.sort = event.sortField?.toString() ?? undefined;
    data.value.order = event.sortOrder ?? undefined;
    data.value.page = 1;

    reload([prop]);
  }

  return {
    onPageChanged,
    onSortChanged,
    reload,
    data,
  };
}
