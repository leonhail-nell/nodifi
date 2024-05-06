import { CircularProgress, Container } from '@mui/material';
import { memo } from 'react';

interface PageLoaderProps {
  isLoading: boolean;
}

export const PageLoader = memo(({ isLoading, ...rest }: PageLoaderProps) => {
  if (!isLoading) return null;

  return (
    <Container
      disableGutters
      sx={{
        background: 'rgba(255,255,255,0.6)',
        position: 'absolute',
        top: 0,
        left: 0,
        right: 0,
        bottom: 0,
        zIndex: 99999,
        display: 'flex',
        alignItems: 'center',
        justifyContent: 'center',
      }}
    >
      <CircularProgress {...rest} />
    </Container>
  );
});
