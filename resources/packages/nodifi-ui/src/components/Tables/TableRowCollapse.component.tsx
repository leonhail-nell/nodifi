import { Collapse, CollapseProps, TableCell, TableCellProps, TableRow, TableRowProps } from '@mui/material';
import { ReactNode } from 'react';

interface TableRowCollapseProps {
  open: boolean;
  tableRowProps?: TableRowProps;
  tableCellProps?: TableCellProps;
  collapseProps?: Exclude<CollapseProps, 'open'>;
  children: ReactNode;
}

export const TableRowCollapse = ({
  open,
  tableRowProps,
  tableCellProps,
  collapseProps,
  children,
}: TableRowCollapseProps) => {
  return (
    <TableRow {...tableRowProps}>
      <TableCell sx={{ paddingBottom: '0 !important', paddingTop: '0 !important', border: 'none' }} {...tableCellProps}>
        <Collapse in={open} timeout="auto" unmountOnExit {...collapseProps}>
          {children}
        </Collapse>
      </TableCell>
    </TableRow>
  );
};
