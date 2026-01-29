import { DisplayColumnDef } from '@tanstack/react-table';
import { ActionsMenu, ActionsProps } from '../../../common/ActionsMenu.component';

export interface ActionsColumnConfig<T> {
  getMenuItems: (row: T) => ActionsProps[];
}

export const ACTIONS_COLUMN_ID = 'actions';

export function createActionsDisplayColumn<T>(config: ActionsColumnConfig<T>): DisplayColumnDef<T> {
  return {
    id: ACTIONS_COLUMN_ID,
    cell: ({ row }) => {
      const items = config.getMenuItems(row.original);
      return items.length > 0 ? <ActionsMenu actions={items} /> : null;
    },
    size: 40,
    meta: {
      align: 'center',
    },
  };
}
