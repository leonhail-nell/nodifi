import { Stack } from '@mui/material';
import { ReactNode } from 'react';

export const PageHeader = ({ children }: { children: ReactNode }) => {
  return (
    <Stack mt={4} mb={2} spacing={2}>
      {children}
    </Stack>
  );
};
