import { TextField } from '@mui/material';
import { ComponentPropsWithoutRef } from 'react';

export interface CurrencyFieldProps extends ComponentPropsWithoutRef<typeof TextField> {
  currencyOptions?: CurrencyOptions;
}

export interface CurrencyOptions {
  min?: number;
  max?: number;
  precision?: number;
  thousandSeparator?: string;
}
