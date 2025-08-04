import { Box, TableCell, TableHead, TableRow, TableSortLabel } from '@mui/material';
import { visuallyHidden } from '@mui/utils';
import { MouseEvent } from 'react';
import { Order } from '../../../types';
import { QuoteResultsTableData } from './QuoteResultsTable.component';

interface QuoteResultsTableHeaderProps {
  onRequestSort: (event: MouseEvent<unknown>, property: keyof QuoteResultsTableData) => void;
  order: Order;
  orderBy: string;
  rowCount: number;
}

interface HeadCell {
  id: keyof QuoteResultsTableData;
  label: string;
  align: 'right' | 'left';
  width: number;
}

const headCells: readonly HeadCell[] = [
  {
    id: 'lender',
    label: 'Lender',
    align: 'left',
    width: 140,
  },
  {
    id: 'repayments',
    label: 'Repayments',
    align: 'right',
    width: 140,
  },
  {
    id: 'term',
    label: 'Term',
    align: 'right',
    width: 60,
  },
  {
    id: 'paymentTerms',
    label: 'Payments',
    align: 'right',
    width: 70,
  },
  {
    id: 'balloon',
    label: 'Balloon',
    align: 'right',
    width: 140,
  },
  {
    id: 'customerRate',
    label: 'Customer Rate',
    align: 'right',
    width: 60,
  },
  {
    id: 'bankSetupFee',
    label: 'Establishment Fee',
    align: 'right',
    width: 140,
  },
  {
    id: 'originationFee',
    label: 'Origination Fee',
    align: 'right',
    width: 140,
  },
  {
    id: 'commission',
    label: 'Brokerage Inc GST',
    align: 'right',
    width: 140,
  },
  {
    id: 'amountFinanced',
    label: 'Total Amount Financed',
    align: 'right',
    width: 140,
  },
];

export function QuotesResultsTableHeader(props: QuoteResultsTableHeaderProps) {
  const { order, orderBy, onRequestSort } = props;
  const createSortHandler = (property: keyof QuoteResultsTableData) => (event: React.MouseEvent<unknown>) => {
    onRequestSort(event, property);
  };

  return (
    <TableHead>
      <TableRow>
        {headCells.map((headCell, index) => (
          <TableCell
            key={headCell.id}
            align={headCell.align}
            sx={{
              minWidth: headCell.width,
              position: index === 0 ? 'sticky' : undefined,
              left: index === 0 ? 0 : undefined,
              top: index === 0 ? 0 : undefined,
              zIndex: index === 0 ? 4 : 2,
              whiteSpace: 'nowrap',
            }}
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
        <TableCell width={60} />
      </TableRow>
    </TableHead>
  );
}
