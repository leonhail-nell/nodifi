import { Stack } from '@mui/material';
import { ComponentProps } from 'react';

export interface ExpenseHeadingProps extends ComponentProps<typeof Stack> {
  title: string;
  value: string;
  background?: boolean;
}
