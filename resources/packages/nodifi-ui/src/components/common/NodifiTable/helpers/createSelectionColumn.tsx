import { Checkbox } from '@mui/material';
import { ColumnDef } from '@tanstack/react-table';

export const SELECTION_COLUMN_ID = 'select';

export function createSelectionColumn<T>(): ColumnDef<T> {
  return {
    id: SELECTION_COLUMN_ID,
    header: ({ table }) => (
      <Checkbox
        checked={table.getIsAllRowsSelected()}
        indeterminate={table.getIsSomeRowsSelected()}
        onChange={table.getToggleAllRowsSelectedHandler()}
      />
    ),
    cell: ({ row }) => (
      <Checkbox
        checked={row.getIsSelected()}
        disabled={!row.getCanSelect()}
        indeterminate={row.getIsSomeSelected()}
        onChange={row.getToggleSelectedHandler()}
      />
    ),
    size: 40,
    meta: {
      align: 'center',
    },
  };
}
