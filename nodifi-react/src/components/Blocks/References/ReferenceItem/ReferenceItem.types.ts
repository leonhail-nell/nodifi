import { Stack } from '@mui/material';
import { ComponentPropsWithRef } from 'react';

export interface ReferenceItemProps extends ComponentPropsWithRef<typeof Stack> {
  name: string;
  title: string;
  company?: string;
  addressOne?: string;
  addressTwo?: string;
  phone?: string;
  email?: string;
}
