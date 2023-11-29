import { Card } from '@mui/material';
import { ComponentPropsWithoutRef } from 'react';

export interface EmptyCardProps extends ComponentPropsWithoutRef<typeof Card> {
  title?: string;
}
