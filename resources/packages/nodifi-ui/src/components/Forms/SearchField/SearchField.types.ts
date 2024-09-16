import { TextField } from '@mui/material';
import { ComponentPropsWithoutRef, ReactElement } from 'react';

export interface SearchFieldProps extends ComponentPropsWithoutRef<typeof TextField> {
  onSearch?: (value: string) => void;
  endInputAdornment?: ReactElement;
}
