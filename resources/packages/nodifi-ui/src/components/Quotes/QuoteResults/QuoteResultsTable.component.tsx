import MenuBookOutlinedIcon from '@mui/icons-material/MenuBookOutlined';
import {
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
import { t } from '@nodifi/i18n';
import { TypeOfNodifiEnumValuesPaymentTerm } from '@nodifi/types';
import React, { useCallback, useMemo, useState } from 'react';
import { useFormContext, useWatch } from 'react-hook-form';
import { tableRowNumberValue } from '../../../constants';
import { QuoteFormSchemaType } from '../../../schemas';
import { Order } from '../../../types';
import { removeNonNumeric } from '../../../utils';
import { LenderLogo } from '../../common/LenderLogo.component';
import { GroupItem } from '../../Tables/DataGroup.component';
import { StyledTableRow } from '../../Tables/StyledTableRow.component';
import { QuotesResultsTableHeader } from './QuotesResultsTableHeader.component';

type QuoteTableRowProps = {
  row: QuoteResultsTableData;
  index: number;
  isBrokerKnowledge: boolean;
  noBorderBottom: boolean;
  onClickRow: (row: QuoteResultsTableData) => void;
  onClickRowIcon?: (row: QuoteResultsTableData) => void;
};

const QuoteTableRow = ({
  row,
  index,
  isBrokerKnowledge,
  noBorderBottom,
  onClickRow,
  onClickRowIcon,
}: QuoteTableRowProps) => {
  const {
    name,
    lender,
    amountFinanced,
    balloon,
    term,
    paymentTerms,
    customerRate,
    bankSetupFee,
    originationFee,
    totalCommission,
    repayments,
  } = row;

  return (
    <StyledTableRow hover noBorderBottom={noBorderBottom} tabIndex={-1} key={index} onClick={() => onClickRow(row)}>
      <TableCell
        component="th"
        sx={(theme) => ({
          position: 'sticky',
          left: 0,
          zIndex: 3,
          backgroundColor: 'background.paper',
          textWrap: 'nowrap',
          '.MuiTableRow-hover:hover &': {
            backgroundColor: theme.palette.grey[100],
          },
        })}
      >
        <LenderLogo name={name} slug={lender} maxWidth={60} maxHeight={30} />
      </TableCell>
      <TableCell align={'right'}>
        <Typography noWrap>
          {repayments} /<Typography variant="small">month</Typography>
        </Typography>
      </TableCell>
      <TableCell align={'right'}>
        <Typography noWrap>
          {term}&nbsp;
          <Typography variant="small">mths</Typography>
        </Typography>
      </TableCell>
      <TableCell align={'right'}>
        <Typography noWrap>{t(paymentTerms as TypeOfNodifiEnumValuesPaymentTerm, { ns: 'paymentTerms' })}</Typography>
      </TableCell>
      <TableCell align={'right'}>
        <Typography>{balloon}</Typography>
      </TableCell>
      <TableCell align={'right'}>
        <Typography>{customerRate} %</Typography>
      </TableCell>
      <TableCell align={'right'}>
        <Typography>{bankSetupFee}</Typography>
      </TableCell>
      <TableCell align={'right'}>
        <Typography>{originationFee}</Typography>
      </TableCell>
      <TableCell align={'right'}>
        <Typography>{totalCommission}</Typography>
      </TableCell>
      <TableCell align={'right'}>
        <Typography noWrap>{amountFinanced}</Typography>
      </TableCell>

      {isBrokerKnowledge ? (
        <TableCell align="center">
          <IconButton
            data-testid={`knowledge-button-${index}`}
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
    </StyledTableRow>
  );
};
export interface QuoteResultsTableData {
  name: string;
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
  paymentTerms: string;
}

interface QuoteResultsTableProps {
  maxHeight?: string | number;
  onClickRow?: (row: QuoteResultsTableData) => void;
  onClickRowIcon?: (row: QuoteResultsTableData) => void;
  results?: App.Data.Quotes.ResultData[];
  loading?: boolean;
  parsedLenders?: GroupItem[];
}

function createData(
  name: string,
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
  ppsrFee: string,
  paymentTerms: string
): QuoteResultsTableData {
  return {
    name,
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
    paymentTerms,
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
  maxHeight,
  onClickRow,
  parsedLenders = [],
  onClickRowIcon,
}: QuoteResultsTableProps) {
  const [order, setOrder] = useState<Order>('asc');
  const [orderBy, setOrderBy] = useState<keyof QuoteResultsTableData>('repayments');

  const methods = useFormContext<QuoteFormSchemaType>();

  const paymentTerms = useWatch({
    control: methods.control,
    name: 'loanRequirements.paymentTerms',
  });

  const handleRequestSort = (_event: React.MouseEvent<unknown>, property: keyof QuoteResultsTableData) => {
    const isAsc = orderBy === property && order === 'asc';

    setOrder(isAsc ? 'desc' : 'asc');
    setOrderBy(property);
  };

  const rows: QuoteResultsTableData[] | [] = useMemo(() => {
    return (
      results?.map((row) => {
        return createData(
          row.name,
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
          row?.ppsrFee?.currency || '$0.00',
          paymentTerms
        );
      }) ?? []
    );
  }, [results, paymentTerms]);

  const brokerKnowledgeAvailable = useCallback(
    (row: QuoteResultsTableData) => {
      return parsedLenders.some((lender) =>
        row.lender.replace(/-/g, '').includes(lender.name.toLowerCase().replace(/ /g, ''))
      );
    },
    [parsedLenders]
  );

  const handleClickRow = useCallback(
    (row: QuoteResultsTableData) => {
      if (onClickRow) {
        onClickRow(row);
      }
    },
    [onClickRow]
  );

  const visibleRows = useMemo(() => rows.sort(getComparator(order, orderBy)), [order, orderBy, rows]);

  return (
    <TableContainer
      sx={{
        flexGrow: 1,
        minHeight: 0,
        maxHeight,
        width: '100%',
        overflowY: 'auto',
      }}
    >
      <Table aria-labelledby="tableTitle" stickyHeader data-testid={'quote-results-table'}>
        <QuotesResultsTableHeader
          order={order}
          orderBy={orderBy}
          onRequestSort={handleRequestSort}
          rowCount={rows.length}
        />
        <TableBody sx={{ width: '100%' }}>
          {loading && (
            <TableRow>
              <TableCell colSpan={11}>
                <Stack flexDirection={'row'} justifyContent={'center'}>
                  <CircularProgress />
                </Stack>
              </TableCell>
            </TableRow>
          )}
          {!loading &&
            visibleRows.length > 0 &&
            visibleRows.map((row, index) => (
              <QuoteTableRow
                row={row}
                key={index}
                index={index}
                onClickRow={handleClickRow}
                onClickRowIcon={onClickRowIcon}
                isBrokerKnowledge={brokerKnowledgeAvailable(row)}
                noBorderBottom={index === visibleRows.length - 1}
              />
            ))}
          {!loading && visibleRows.length === 0 && (
            <StyledTableRow noHover noCursor>
              <TableCell colSpan={11} sx={{ textAlign: 'center' }}>
                No Results Found
              </TableCell>
            </StyledTableRow>
          )}
        </TableBody>
      </Table>
    </TableContainer>
  );
}
