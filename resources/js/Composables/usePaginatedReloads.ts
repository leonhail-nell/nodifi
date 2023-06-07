import { DataTablePageEvent, DataTableSortEvent } from 'primevue/datatable';
import { Ref, UnwrapRef } from 'vue';
import useInertiaReloads from './useInertiaReloads';

type PageData = {
  page: string;
  sort?: string;
  order?: string;
};

export function usePaginatedReloads<T extends object>(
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
    page: String(1),
    sort: undefined,
    order: String(-1),
  });

  function onPageChanged(event: DataTablePageEvent) {
    data.value.page = String(event.page + 1);

    reload([prop]);
  }

  function onSortChanged(event: DataTableSortEvent) {
    data.value.sort = event.sortField?.toString() ?? undefined;
    data.value.order = String(event.sortOrder) ?? undefined;
    data.value.page = String(1);

    reload([prop]);
  }

  return {
    onPageChanged,
    onSortChanged,
    reload,
    data,
  };
}
