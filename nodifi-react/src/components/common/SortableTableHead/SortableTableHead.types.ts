import { Order } from '@/components';
import { PropertyPath } from '@/types';

export interface SortableHeadCell<T> {
  id?: PropertyPath<T>;
  label: string;
  numeric?: boolean;
  sortable?: boolean;
}

export interface SortableTableHeadProps<T> {
  selectable?: boolean;
  onSelectAllClick?: (event: React.ChangeEvent<HTMLInputElement>) => void;
  rowCount?: number;
  onRequestSort: (event: React.MouseEvent<unknown>, property: PropertyPath<T>) => void;
  order: Order;
  orderKey: string;
  headCells: SortableHeadCell<T>[];
}
