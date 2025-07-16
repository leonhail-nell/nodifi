import { Box, Checkbox, TableCell, TableCellProps, TableHead, TableRow, TableSortLabel } from '@mui/material';
import { visuallyHidden } from '@mui/utils';
import { Order } from '../../types';

interface SortableTableHeadProps<T> {
  selectable?: boolean;
  onSelectAllClick?: (event: React.ChangeEvent<HTMLInputElement>) => void;
  rowCount?: number;
  onRequestSort: (event: React.MouseEvent<unknown>, property: T) => void;
  order: Order;
  orderKey: string;
  headCells: SortableHeadCell<T>[];
}

export interface SortableHeadCell<T> {
  id?: T;
  label: string;
  sortable?: boolean;
  props?: Omit<TableCellProps, 'children' | 'key'>;
}

export const SortableTableHead = <T,>({
  selectable,
  onSelectAllClick,
  order,
  orderKey,
  onRequestSort,
  headCells,
}: SortableTableHeadProps<T>) => {
  const createSortHandler = (property: T) => (event: React.MouseEvent<unknown>) => {
    onRequestSort(event, property);
  };

  return (
    <TableHead>
      <TableRow>
        {selectable && (
          <TableCell padding={'checkbox'}>
            <Checkbox
              color={'primary'}
              onChange={onSelectAllClick}
              slotProps={{
                input: {
                  'aria-label': 'select all',
                },
              }}
            />
          </TableCell>
        )}
        {headCells.map((headCell) => (
          <TableCell
            key={headCell.label}
            sortDirection={orderKey === headCell.id ? order : false}
            sx={{ cursor: headCell.sortable ? 'pointer' : 'default' }}
            {...headCell.props}
          >
            {headCell.sortable ? (
              <TableSortLabel
                active={orderKey === headCell.id}
                direction={orderKey === headCell.id ? order : 'asc'}
                onClick={headCell?.id ? createSortHandler(headCell?.id) : () => {}}
              >
                {headCell.label}
                {orderKey === headCell.id ? (
                  <Box component={'span'} sx={visuallyHidden}>
                    {order === 'desc' ? 'sorted descending' : 'sorted ascending'}
                  </Box>
                ) : null}
              </TableSortLabel>
            ) : (
              headCell.label
            )}
          </TableCell>
        ))}
      </TableRow>
    </TableHead>
  );
};
