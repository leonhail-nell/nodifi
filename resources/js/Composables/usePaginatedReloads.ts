import type { DataTablePageEvent, DataTableSortEvent } from 'primevue/datatable';
import type { Ref, UnwrapRef } from 'vue';
import useInertiaReloads from './useInertiaReloads';

type PageData = {
  page: number;
  sort?: string;
  order?: number;
};

export function usePaginatedReloads<T extends Record<string, string | number | undefined>>(
  prop: string,
  defaultData: T
): {
  reload: (only: string[], after?: () => void) => void;
  data: Ref<UnwrapRef<T & PageData>>;
  onPageChanged: (event: DataTablePageEvent) => void;
  onSortChanged: (event: DataTableSortEvent) => void;
} {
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
