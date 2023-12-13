import { CircularProgress } from '@mui/material';
import { memo } from 'react';

interface PageLoaderProps {
  isLoading: boolean;
}

export const PageLoader = memo(({ isLoading, ...rest }: PageLoaderProps) => {
  if (!isLoading) return null;

  return <CircularProgress sx={{ position: 'absolute', top: '50%', left: '50%' }} {...rest} />;
});
