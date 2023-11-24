import { MouseEvent } from 'react';

export interface QuoteResultsTableHeaderProps {
  selectable?: boolean;
  onRequestSort: (event: MouseEvent<unknown>, property: keyof QuoteResultsTableData) => void;
  onSelectAllClick: (event: React.ChangeEvent<HTMLInputElement>) => void;
  order: Order;
  orderBy: string;
  rowCount: number;
}

export interface QuoteResultsTableData {
  lender: string;
  repayments: number;
  rate: number;
  term: number;
  balloon: number;
  commission: number;
}

export interface QuoteResultsTableProps {
  selectable?: boolean;
  onChange?: (value: string[]) => void;
  results?: App.Data.Quotes.ResultData[];
  loading?: boolean;
}

export interface HeadCell {
  id: keyof QuoteResultsTableData;
  label: string;
  numeric: boolean;
}

export type Order = 'asc' | 'desc';
