import { CircularProgress, CircularProgressPropsColorOverrides } from '@mui/material';
import { OverridableStringUnion } from '@mui/types';
import { memo } from 'react';

interface FullPageLoaderProps {
  isLoading: boolean;
  color?: OverridableStringUnion<
    'inherit' | 'info' | 'primary' | 'secondary' | 'error' | 'success' | 'warning',
    CircularProgressPropsColorOverrides
  >;
}

export const FullPageLoader = memo(({ isLoading }: FullPageLoaderProps) => {
  if (!isLoading) return null;

  return <CircularProgress sx={{ position: 'absolute', top: '50%', left: '50%' }} />;
});
