import MenuBookOutlinedIcon from '@mui/icons-material/MenuBookOutlined';
import {
  Box,
  Checkbox,
  CircularProgress,
  IconButton,
  Stack,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableRow,
  Typography,
} from '@mui/material';
import React, { useCallback, useEffect, useMemo, useState } from 'react';
import { KeyOfLenderLogosFromSlug, LenderLogosFromSlug, tableRowNumberValue } from '../../../constants';
import { useBrokerHubContext } from '../../../providers';
import { Order } from '../../../types';
import { removeNonNumeric } from '../../../utils';
import { QuotesResultsTableHeader } from './QuotesResultsTableHeader.component';

export interface QuoteResultsTableData {
  lender: string;
  lenderAlgoSlug: string;
  repayments: string;
  rate: string;
  term: number;
  balloon: string;
  monthlyPayment: string;
  monthlyAccountFee: string;
  commission: string;
  totalCommission: string;
  amountFinanced: string;
  loanAmount: string;
  bankSetupFee: string;
  originationFee: string;
  customerRate: string;
  riskFee: string;
  ppsrFee: string;
}

interface QuoteResultsTableProps {
  maxHeight?: string | number;
  selectable?: boolean;
  onClickRow?: (row: QuoteResultsTableData) => void;
  onChange?: (value: string[]) => void;
  onClickRowIcon?: (row: QuoteResultsTableData) => void;
  results?: App.Data.Quotes.ResultData[];
  loading?: boolean;
  isApplicationQuote?: boolean;
}

function createData(
  lender: string,
  lenderAlgoSlug: string,
  repayments: string,
  rate: string,
  term: number,
  balloon: string,
  monthlyPayment: string,
  monthlyAccountFee: string,
  commission: string,
  totalCommission: string,
  loanAmount: string,
  amountFinanced: string,
  bankSetupFee: string,
  originationFee: string,
  customerRate: string,
  riskFee: string,
  ppsrFee: string
): QuoteResultsTableData {
  return {
    lender,
    lenderAlgoSlug,
    repayments,
    rate,
    term,
    balloon,
    monthlyPayment,
    monthlyAccountFee,
    commission,
    totalCommission,
    loanAmount,
    amountFinanced,
    bankSetupFee,
    originationFee,
    customerRate,
    riskFee,
    ppsrFee,
  };
}

function descendingComparator<T>(a: T, b: T, orderBy: keyof T) {
  const aValue = tableRowNumberValue.includes(orderBy as string)
    ? parseFloat(removeNonNumeric(a[orderBy] as string))
    : a[orderBy];
  const bValue = tableRowNumberValue.includes(orderBy as string)
    ? parseFloat(removeNonNumeric(b[orderBy] as string))
    : b[orderBy];

  if (bValue < aValue) {
    return -1;
  }
  if (bValue > aValue) {
    return 1;
  }
  return 0;
}

// eslint-disable-next-line @typescript-eslint/no-explicit-any
function getComparator<Key extends keyof any>(
  order: Order,
  orderBy: Key
): (a: { [key in Key]: number | string }, b: { [key in Key]: number | string }) => number {
  return order === 'desc'
    ? (a, b) => descendingComparator(a, b, orderBy)
    : (a, b) => -descendingComparator(a, b, orderBy);
}

export function QuoteResultsTable({
  results,
  loading,
  onChange,
  maxHeight,
  onClickRow,
  selectable = false,
  isApplicationQuote = false,
  onClickRowIcon,
}: QuoteResultsTableProps) {
  const { parsedLenders } = useBrokerHubContext();
  const [order, setOrder] = useState<Order>('asc');
  const [orderBy, setOrderBy] = useState<keyof QuoteResultsTableData>('repayments');
  const [selected, setSelected] = useState<string[]>([]);

  const handleRequestSort = (_event: React.MouseEvent<unknown>, property: keyof QuoteResultsTableData) => {
    const isAsc = orderBy === property && order === 'asc';

    setOrder(isAsc ? 'desc' : 'asc');
    setOrderBy(property);
  };

  const rows: QuoteResultsTableData[] | [] = useMemo(() => {
    return (
      results?.map((row) => {
        return createData(
          row.lenderSlug,
          row.lenderQuoteAlgorithmSlug,
          row?.monthlyPayment?.currency || '$0.00',
          row.interestRate,
          row.termInMonths,
          row?.balloon?.currency || '$0.00',
          row?.monthlyPayment?.currency || '$0.00',
          row?.monthlyAccountFee?.currency || '$0.00',
          row?.commission?.currency || '$0.00',
          row?.totalCommission?.currency || '$0.00',
          row?.loanAmount?.currency || '$0.00',
          row?.amountFinanced?.currency || '$0.00',
          row?.bankSetupFee?.currency || '$0.00',
          row?.originationFee?.currency || '$0.00',
          row.customerRate,
          row?.riskFee?.currency || '$0.00',
          row?.ppsrFee?.currency || '$0.00'
        );
      }) ?? []
    );
  }, [results]);

  const handleSelectAllClick = (event: React.ChangeEvent<HTMLInputElement>) => {
    if (event.target.checked) {
      const newSelected = rows.map((row) => row.lenderAlgoSlug);
      setSelected(newSelected);
      return;
    }
    setSelected([]);
  };

  const handleClick = (lender: string) => {
    const isSelected = selected.includes(lender);
    if (isSelected) {
      setSelected((prevSelected) => prevSelected.filter((i) => i !== lender));
    } else {
      setSelected((prevSelected) => [...prevSelected, lender]);
    }
  };

  const brokerKnowledgeAvailable = useCallback(
    (row: QuoteResultsTableData) => {
      return parsedLenders.some((lender) =>
        row.lenderAlgoSlug.replace(/-/g, '').includes(lender.name.toLowerCase().replace(/ /g, ''))
      );
    },
    [parsedLenders]
  );

  const visibleRows = React.useMemo(() => rows.sort(getComparator(order, orderBy)), [order, orderBy, rows]);

  useEffect(() => {
    if (onChange) {
      onChange(selected);
    }
  }, [selected, onChange]);

  return (
    <Box sx={{ width: '100%' }}>
      <TableContainer sx={{ maxHeight, minWidth: 700 }}>
        <Table aria-labelledby="tableTitle" stickyHeader data-testid={'quote-results-table'}>
          <QuotesResultsTableHeader
            isApplicationQuote={isApplicationQuote}
            selectable={selectable}
            order={order}
            orderBy={orderBy}
            onRequestSort={handleRequestSort}
            onSelectAllClick={handleSelectAllClick}
            rowCount={rows.length}
          />
          <TableBody sx={{ width: '100%' }}>
            {loading ? (
              <TableRow>
                <TableCell colSpan={7}>
                  <Stack flexDirection={'row'} justifyContent={'center'}>
                    <CircularProgress />
                  </Stack>
                </TableCell>
              </TableRow>
            ) : (
              visibleRows.length > 0 &&
              visibleRows.map((row, idx) => {
                const isSelected = selected.includes(row.lenderAlgoSlug);
                return (
                  <TableRow
                    hover
                    tabIndex={-1}
                    key={idx}
                    onClick={() => {
                      handleClick(row.lenderAlgoSlug || String(idx));

                      if (onClickRow) {
                        onClickRow(row);
                      }
                    }}
                  >
                    {selectable && (
                      <TableCell padding="checkbox">
                        <Checkbox color="primary" checked={isSelected} />
                      </TableCell>
                    )}
                    <TableCell component="th">
                      <Box
                        component="img"
                        maxWidth={60}
                        maxHeight={30}
                        justifySelf={'center'}
                        src={LenderLogosFromSlug[row.lender as KeyOfLenderLogosFromSlug]}
                        alt={row.lender}
                        loading="lazy"
                      />
                    </TableCell>
                    <TableCell align="right">
                      <Typography noWrap>
                        {row.repayments} /<Typography variant="small">month</Typography>
                      </Typography>
                    </TableCell>
                    <TableCell align="right">
                      <Typography>{row.customerRate} %</Typography>
                    </TableCell>
                    <TableCell align="right">
                      <Typography noWrap>
                        {row.term}&nbsp;
                        <Typography variant="small">months</Typography>
                      </Typography>
                    </TableCell>
                    <TableCell align="right">
                      <Typography>{row.balloon}</Typography>
                    </TableCell>
                    <TableCell align="right">
                      <Typography>{row.totalCommission}</Typography>
                    </TableCell>
                    {isApplicationQuote && brokerKnowledgeAvailable(row) ? (
                      <TableCell align="center">
                        <IconButton
                          data-testId={`knowledge-button-${idx}`}
                          onClick={(e) => {
                            e.stopPropagation();
                            onClickRowIcon?.(row);
                          }}
                        >
                          <MenuBookOutlinedIcon fontSize={'small'} color={'info'} />
                        </IconButton>
                      </TableCell>
                    ) : (
                      <TableCell />
                    )}
                  </TableRow>
                );
              })
            )}
          </TableBody>
        </Table>
      </TableContainer>
    </Box>
  );
}
