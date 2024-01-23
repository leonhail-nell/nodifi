import { Stack } from '@mui/material';
import { ComponentProps, ReactNode } from 'react';

export interface PageContentProps extends ComponentProps<typeof Stack> {
  children: ReactNode;
}

export const PageContent = ({ children, ...rest }: { children: ReactNode }) => {
  return (
    <Stack flexGrow={1} mb={4} {...rest}>
      {children}
    </Stack>
  );
};
