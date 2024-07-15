import { StackProps, Typography } from '@mui/material';
import { ComponentPropsWithoutRef } from 'react';

export interface KeyValueProps extends StackProps {
  keyText?: string | number | null;
  valueText?: string | number | null;
  keyProps?: ComponentPropsWithoutRef<typeof Typography>;
  valueProps?: ComponentPropsWithoutRef<typeof Typography>;
}
