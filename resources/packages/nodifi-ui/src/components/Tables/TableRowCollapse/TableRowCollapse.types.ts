import { CollapseProps, TableCellProps, TableRowProps } from '@mui/material';
import { ReactNode } from 'react';

export interface TableRowCollapseProps {
  open: boolean;
  tableRowProps?: TableRowProps;
  tableCellProps?: TableCellProps;
  collapseProps?: Exclude<CollapseProps, 'open'>;
  children: ReactNode;
}
