import { IconButton } from '@mui/material';
import { DisplayColumnDef } from '@tanstack/react-table';
import { ReactNode } from 'react';

export interface ActionColumnConfig<T> {
  icon: ReactNode;
  onClick?: (row: T) => void;
  tooltip?: string | ((row: T) => string);
  disabled?: boolean | ((row: T) => boolean);
}

export const ACTION_COLUMN_ID = 'action';

export function createActionDisplayColumn<T>(config: ActionColumnConfig<T>): DisplayColumnDef<T> {
  return {
    id: ACTION_COLUMN_ID,
    cell: ({ row }) => (
      <IconButton onClick={() => config.onClick?.(row.original)} size="small">
        {config.icon}
      </IconButton>
    ),
    size: 40,
    meta: {
      align: 'center',
    },
  };
}
