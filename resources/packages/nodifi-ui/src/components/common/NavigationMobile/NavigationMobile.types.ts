import { AppBar } from '@mui/material';
import { ComponentPropsWithoutRef } from 'react';

export interface NavigationMobileProps extends ComponentPropsWithoutRef<typeof AppBar> {
  onClick?: () => void;
}
