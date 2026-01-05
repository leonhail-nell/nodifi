import { Stack } from '@mui/material';
import { ComponentProps, ReactNode } from 'react';

interface PageHeaderProps extends ComponentProps<typeof Stack> {
  children?: ReactNode;
}

export const PageHeader = ({ children, ...rest }: PageHeaderProps) => {
  return (
    <Stack spacing={2} {...rest}>
      {children}
    </Stack>
  );
};
