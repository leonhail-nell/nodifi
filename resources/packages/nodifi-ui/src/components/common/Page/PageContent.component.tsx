import { Box, CircularProgress, Stack } from '@mui/material';
import { ComponentProps, ReactNode } from 'react';

export interface PageContentProps extends ComponentProps<typeof Stack> {
  isLoading?: boolean;
  children: ReactNode;
}

export const PageContent = ({ isLoading, children, ...rest }: PageContentProps) => {
  return (
    <Stack flexGrow={1} paddingBottom={{ xs: 8, sm: 4 }} position={'relative'} {...rest}>
      {isLoading && (
        <Box
          sx={{
            position: 'absolute',
            display: 'flex',
            alignItems: 'center',
            justifyContent: 'center',
            overflow: 'hidden',
            height: '100%',
            width: '100%',
            zIndex: 99999,
            background: 'rgba(255,255,255,0.6)',
          }}
        >
          <CircularProgress />
        </Box>
      )}
      {children}
    </Stack>
  );
};
