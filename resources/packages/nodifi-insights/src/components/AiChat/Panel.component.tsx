import { Stack } from '@mui/material';
import { ReactNode } from 'react';

export const Panel = ({ children }: { children: ReactNode }) => {
  return (
    <Stack
      spacing={2}
      position={'relative'}
      flex={1}
      sx={(theme) => ({
        backgroundColor: theme.palette.grey[50],
        boxShadow: theme.customShadows.primary,
        borderColor: 'white',
        borderStyle: 'solid',
        borderWidth: '3px',
        borderRadius: 1,
        padding: 3,
        width: '100%',
        overflow: 'hidden',
      })}
    >
      {children}
    </Stack>
  );
};
