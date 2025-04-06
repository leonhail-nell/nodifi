import { MouseEvent } from 'react';

export interface QuoteResultsTableHeaderProps {
  selectable?: boolean;
  onRequestSort: (event: MouseEvent<unknown>, property: keyof QuoteResultsTableData) => void;
  onSelectAllClick: (event: React.ChangeEvent<HTMLInputElement>) => void;
  order: Order;
  orderBy: string;
  rowCount: number;
  isApplicationQuote?: boolean;
}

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

export type SelectedApplicationQuote = QuoteResultsTableData & { paymentTerms?: string };

export interface QuoteResultsTableProps {
  maxHeight?: string | number;
  selectable?: boolean;
  onClickRow?: (row: QuoteResultsTableData) => void;
  onChange?: (value: string[]) => void;
  onClickRowIcon?: (row: QuoteResultsTableData) => void;
  results?: App.Data.Quotes.ResultData[];
  loading?: boolean;
  isApplicationQuote?: boolean;
}

export interface HeadCell {
  id: keyof QuoteResultsTableData;
  label: string;
  numeric: boolean;
}

export type Order = 'asc' | 'desc';
