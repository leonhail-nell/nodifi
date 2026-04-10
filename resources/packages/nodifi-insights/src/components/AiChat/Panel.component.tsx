import { Stack, StackProps } from '@mui/material';
import { ReactNode } from 'react';

interface PanelProps extends StackProps {
  children: ReactNode;
}

export const Panel = ({ children, sx, ...rest }: PanelProps) => {
  return (
    <Stack
      spacing={2}
      position={'relative'}
      sx={[
        (theme) => ({
          backgroundColor: theme.palette.grey[50],
          boxShadow: theme.customShadows.primary,
          borderColor: 'white',
          borderStyle: 'solid',
          borderWidth: '3px',
          borderRadius: 1,
          padding: 3,
          width: '100%',
          overflow: 'hidden',
        }),
        ...(Array.isArray(sx) ? sx : [sx]),
      ]}
      {...rest}
    >
      {children}
    </Stack>
  );
};
