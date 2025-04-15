import { Stack } from '@mui/material';
import { ComponentProps, ReactNode } from 'react';

export interface PageHeaderProps extends ComponentProps<typeof Stack> {
  children?: ReactNode;
}

export const PageHeader = ({ children, ...rest }: PageHeaderProps) => {
  return (
    <Stack mt={4} mb={2} spacing={2} {...rest}>
      {children}
    </Stack>
  );
};
