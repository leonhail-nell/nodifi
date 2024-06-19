import { Stack } from '@mui/material';
import { ComponentProps, ReactNode } from 'react';

export interface PageFooterProps extends ComponentProps<typeof Stack> {
  children: ReactNode;
}

export const PageFooter = ({ children, ...rest }: PageFooterProps) => {
  return (
    <Stack mt={4} mb={2} spacing={2} {...rest}>
      {children}
    </Stack>
  );
};
