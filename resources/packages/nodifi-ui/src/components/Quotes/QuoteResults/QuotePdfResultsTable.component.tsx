import {
  Box,
  Checkbox,
  CircularProgress,
  Stack,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableHead,
  TableRow,
  Typography,
} from '@mui/material';
import { capitalize } from 'lodash';
import React, { useCallback, useEffect, useMemo, useState } from 'react';
import { LenderLogo } from '../../common/LenderLogo.component';
import { StyledTableRow } from '../../Tables/StyledTableRow.component';

type QuoteTableRowProps = {
  row: QuoteResultsTableData;
  index: number;
  selected: string[];
  noBorderBottom: boolean;
  onClickRow: (lender: string) => void;
};

interface QuoteResultsTableHeaderProps {
  selectable?: boolean;
  onSelectAllClick: (event: React.ChangeEvent<HTMLInputElement>) => void;
}

const HeadCells: readonly HeadCell[] = [
  {
    id: 'lender',
    label: 'Lender',
    align: 'left',
    width: 150,
  },
  {
    id: 'repayments',
    label: 'Repayments',
    align: 'right',
    width: 150,
  },
  {
    id: 'customerRate',
    label: 'Rate',
    align: 'right',
    width: 60,
  },
  {
    id: 'term',
    label: 'Term',
    align: 'right',
    width: 60,
  },
  {
    id: 'balloon',
    label: 'Balloon',
    align: 'right',
    width: 120,
  },
  {
    id: 'commission',
    label: 'Commission',
    align: 'right',
    width: 150,
  },
];

interface HeadCell {
  id: keyof QuoteResultsTableData;
  label: string;
  align: 'right' | 'left';
  width: number;
  isPDf?: boolean;
}

const QuoteTableRow = ({ row, index, selected, noBorderBottom, onClickRow }: QuoteTableRowProps) => {
  const { lenderAlgoSlug, lender, balloon, term, customerRate, repayments, commission } = row;

  const isSelected = selected.includes(lenderAlgoSlug);

  return (
    <StyledTableRow
      noBorderBottom={noBorderBottom}
      tabIndex={-1}
      key={index}
      onClick={() => onClickRow(lenderAlgoSlug || String(index))}
    >
      <TableCell sx={{ paddingRight: 0 }}>
        <Checkbox color="primary" sx={(theme) => ({ padding: theme.spacing(0.5) })} checked={isSelected} />
      </TableCell>
      <TableCell component="th" sx={{ paddingLeft: 0 }}>
        <LenderLogo name={capitalize(lender)} slug={lender} maxWidth={60} maxHeight={30} />
      </TableCell>
      <TableCell align={'right'}>
        <Typography noWrap>
          {repayments} /<Typography variant="small">month</Typography>
        </Typography>
      </TableCell>
      <TableCell align={'right'}>
        <Typography>{customerRate} %</Typography>
      </TableCell>
      <TableCell align={'right'}>
        <Typography noWrap>
          {term}&nbsp;
          <Typography variant="small">mths</Typography>
        </Typography>
      </TableCell>
      <TableCell align={'right'}>
        <Typography>{balloon}</Typography>
      </TableCell>
      <TableCell align={'right'}>
        <Typography>{commission}</Typography>
      </TableCell>
    </StyledTableRow>
  );
};

const QuoteTableHeader = (props: QuoteResultsTableHeaderProps) => {
  const { onSelectAllClick } = props;

  return (
    <TableHead>
      <TableRow>
        <TableCell sx={{ paddingRight: 0 }}>
          <Checkbox
            color="primary"
            onChange={onSelectAllClick}
            sx={(theme) => ({ padding: theme.spacing(0.5) })}
            inputProps={{
              'aria-label': 'select all lenders',
            }}
          />
        </TableCell>
        {HeadCells.map((headCell, index) => (
          <TableCell key={headCell.id} align={headCell.align} sx={{ paddingLeft: index === 0 ? 0 : undefined }}>
            {headCell.label}
          </TableCell>
        ))}
      </TableRow>
    </TableHead>
  );
};

export interface QuoteResultsTableData {
  lender: string;
  lenderAlgoSlug: string;
  repayments: string;
  term: number;
  balloon: string;
  commission: string;
  customerRate: string;
}

interface QuoteResultsTableProps {
  maxHeight?: string | number;
  onChange?: (value: string[]) => void;
  results?: App.Data.Quotes.ResultData[];
  loading?: boolean;
}

function createData(
  lender: string,
  lenderAlgoSlug: string,
  repayments: string,
  term: number,
  balloon: string,
  commission: string,
  customerRate: string
): QuoteResultsTableData {
  return {
    lender,
    lenderAlgoSlug,
    repayments,
    term,
    balloon,
    commission,
    customerRate,
  };
}

export function QuotePdfResultsTable({ results, loading, onChange, maxHeight }: QuoteResultsTableProps) {
  const [selected, setSelected] = useState<string[]>([]);

  const rows: QuoteResultsTableData[] | [] = useMemo(() => {
    return (
      results?.map((row) => {
        return createData(
          row.lenderSlug,
          row.lenderQuoteAlgorithmSlug,
          row?.monthlyPayment?.currency || '$0.00',
          row.termInMonths,
          row?.balloon?.currency || '$0.00',
          row?.commission?.currency || '$0.00',
          row.customerRate
        );
      }) ?? []
    );
  }, [results]);

  const handleSelectAllClick = useCallback(
    (event: React.ChangeEvent<HTMLInputElement>) => {
      if (event.target.checked) {
        const newSelected = rows.map((row) => row.lenderAlgoSlug);
        setSelected(newSelected);
        return;
      }
      setSelected([]);
    },
    [setSelected, rows]
  );

  const handleClickRow = useCallback(
    (lender: string) => {
      const isSelected = selected.includes(lender);

      if (isSelected) {
        return setSelected((prevSelected) => prevSelected.filter((i) => i !== lender));
      }

      return setSelected((prevSelected) => [...prevSelected, lender]);
    },
    [setSelected, selected]
  );

  useEffect(() => {
    if (onChange) {
      onChange(selected);
    }
  }, [selected, onChange]);

  return (
    <Box sx={{ width: '100%' }}>
      <TableContainer sx={{ maxHeight, minWidth: 700 }}>
        <Table aria-labelledby="tableTitle" stickyHeader data-testid={'quote-results-table'}>
          <QuoteTableHeader onSelectAllClick={handleSelectAllClick} />
          <TableBody sx={{ width: '100%' }}>
            {loading && (
              <TableRow>
                <TableCell colSpan={7}>
                  <Stack flexDirection={'row'} justifyContent={'center'}>
                    <CircularProgress />
                  </Stack>
                </TableCell>
              </TableRow>
            )}
            {!loading &&
              rows.length > 0 &&
              rows.map((row, index) => (
                <QuoteTableRow
                  row={row}
                  key={index}
                  index={index}
                  onClickRow={handleClickRow}
                  selected={selected}
                  noBorderBottom={index === rows.length - 1}
                />
              ))}
            {!loading && rows.length === 0 && (
              <StyledTableRow noHover noCursor>
                <TableCell colSpan={7} sx={{ textAlign: 'center' }}>
                  No Results Found
                </TableCell>
              </StyledTableRow>
            )}
          </TableBody>
        </Table>
      </TableContainer>
    </Box>
  );
}
