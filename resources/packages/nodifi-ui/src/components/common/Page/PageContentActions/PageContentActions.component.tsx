import { Stack, StackProps } from '@mui/material';
import { ReactNode } from 'react';

interface PageContentActionsProps extends StackProps {
  children: ReactNode;
}

export const PageContentActions = ({ children, ...rest }: PageContentActionsProps) => {
  return (
    <Stack
      direction={'row'}
      justifyContent={'end'}
      alignItems={'center'}
      bgcolor={(theme) => theme.palette.grey['100']}
      borderRadius={0.5}
      padding={2}
      spacing={2}
      mb={2}
      {...rest}
    >
      {children}
    </Stack>
  );
};
