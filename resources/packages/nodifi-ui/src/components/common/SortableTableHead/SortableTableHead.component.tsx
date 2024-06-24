import { SortableTableHeadProps } from '@/components';
import { PropertyPath } from '@/types';
import { Box, Checkbox, TableCell, TableHead, TableRow, TableSortLabel } from '@mui/material';
import { visuallyHidden } from '@mui/utils';

export const SortableTableHead = <T,>({
  selectable,
  onSelectAllClick,
  order,
  orderKey,
  onRequestSort,
  headCells,
}: SortableTableHeadProps<T>) => {
  const createSortHandler = (property: PropertyPath<T>) => (event: React.MouseEvent<unknown>) => {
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
              inputProps={{
                'aria-label': 'select all',
              }}
            />
          </TableCell>
        )}
        {headCells.map((headCell) => (
          <TableCell
            key={headCell.label}
            sortDirection={orderKey === headCell.id ? order : false}
            align={headCell.numeric ? 'right' : 'left'}
          >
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
          </TableCell>
        ))}
      </TableRow>
    </TableHead>
  );
};
