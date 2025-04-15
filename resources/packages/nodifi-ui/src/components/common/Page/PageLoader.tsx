import { Box, CircularProgress } from '@mui/material';
import { memo } from 'react';

interface PageLoaderProps {
  isLoading: boolean;
}

export const PageLoader = memo(({ isLoading = false, ...rest }: PageLoaderProps) => {
  if (!isLoading) return null;

  return (
    <Box
      sx={{
        background: 'rgba(255,255,255,0.6)',
        position: 'absolute',
        top: 0,
        left: 0,
        right: 0,
        bottom: 0,
        zIndex: 99999,
      }}
      data-testid={'page-loader'}
    >
      <CircularProgress {...rest} sx={{ position: 'sticky', top: '50%', left: '50%' }} />
    </Box>
  );
});
