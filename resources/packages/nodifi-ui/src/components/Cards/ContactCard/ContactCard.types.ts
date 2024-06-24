import { Card } from '@mui/material';
import { ComponentPropsWithoutRef } from 'react';

export interface ContactCardProps extends ComponentPropsWithoutRef<typeof Card> {
  name: string;
  team?: string;
  role?: string;
  email?: string;
  phone: string | null;
  image?: string;
}
