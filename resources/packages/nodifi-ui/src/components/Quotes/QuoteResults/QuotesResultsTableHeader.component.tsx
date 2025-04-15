import { Box, Checkbox, TableCell, TableHead, TableRow, TableSortLabel } from '@mui/material';
import { visuallyHidden } from '@mui/utils';
import { MouseEvent } from 'react';
import { Order } from '../../../types';
import { QuoteResultsTableData } from './QuoteResultsTable.component';

interface QuoteResultsTableHeaderProps {
  selectable?: boolean;
  onRequestSort: (event: MouseEvent<unknown>, property: keyof QuoteResultsTableData) => void;
  onSelectAllClick: (event: React.ChangeEvent<HTMLInputElement>) => void;
  order: Order;
  orderBy: string;
  rowCount: number;
  isApplicationQuote?: boolean;
}

interface HeadCell {
  id: keyof QuoteResultsTableData;
  label: string;
  numeric: boolean;
}

const headCells: readonly HeadCell[] = [
  {
    id: 'lender',
    numeric: false,
    label: 'Lender',
  },
  {
    id: 'repayments',
    numeric: true,
    label: 'Repayments',
  },
  {
    id: 'customerRate',
    numeric: true,
    label: 'Rate',
  },
  {
    id: 'term',
    numeric: true,
    label: 'Term',
  },
  {
    id: 'balloon',
    numeric: true,
    label: 'Balloon',
  },
  {
    id: 'totalCommission',
    numeric: true,
    label: 'Commission',
  },
];

export function QuotesResultsTableHeader(props: QuoteResultsTableHeaderProps) {
  const { order, orderBy, onRequestSort, onSelectAllClick, selectable, isApplicationQuote = false } = props;
  const createSortHandler = (property: keyof QuoteResultsTableData) => (event: React.MouseEvent<unknown>) => {
    onRequestSort(event, property);
  };

  return (
    <TableHead>
      <TableRow>
        {selectable && (
          <TableCell padding="checkbox">
            <Checkbox
              color="primary"
              onChange={onSelectAllClick}
              inputProps={{
                'aria-label': 'select all desserts',
              }}
            />
          </TableCell>
        )}
        {headCells.map((headCell) => (
          <TableCell
            key={headCell.id}
            align={headCell.numeric ? 'right' : 'left'}
            sortDirection={orderBy === headCell.id ? order : false}
          >
            <TableSortLabel
              active={orderBy === headCell.id}
              direction={orderBy === headCell.id ? order : 'asc'}
              onClick={createSortHandler(headCell.id)}
            >
              {headCell.label}
              {orderBy === headCell.id ? (
                <Box component="span" sx={visuallyHidden}>
                  {order === 'desc' ? 'sorted descending' : 'sorted ascending'}
                </Box>
              ) : null}
            </TableSortLabel>
          </TableCell>
        ))}
        {isApplicationQuote && <TableCell />}
      </TableRow>
    </TableHead>
  );
}
