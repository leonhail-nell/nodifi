import { StackProps, Typography } from '@mui/material';
import { ComponentPropsWithoutRef } from 'react';

export type KeyValueProps = {
  keyText?: string | number | null;
  valueText?: string | number | null;
  keyProps?: ComponentPropsWithoutRef<typeof Typography>;
  valueProps?: ComponentPropsWithoutRef<typeof Typography>;
  direction?: StackProps['direction'];
};
