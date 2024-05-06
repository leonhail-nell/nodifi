import { Stack } from '@mui/material';
import { ComponentProps, ReactNode } from 'react';

export interface PageContentProps extends ComponentProps<typeof Stack> {
  loading?: boolean;
  children: ReactNode;
}

export const PageContent = ({ children, ...rest }: PageContentProps) => {
  return (
    <Stack flexGrow={1} pb={4} position={'relative'} {...rest}>
      {children}
    </Stack>
  );
};
