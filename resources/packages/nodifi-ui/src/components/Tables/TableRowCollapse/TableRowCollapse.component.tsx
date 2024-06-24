import { Collapse, TableCell, TableRow } from '@mui/material';
import { TableRowCollapseProps } from './TableRowCollapse.types';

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
