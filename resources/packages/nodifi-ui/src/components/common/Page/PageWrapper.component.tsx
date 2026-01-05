import { Stack, StackProps } from '@mui/material';
import { ReactNode, useMemo } from 'react';
import { PageVariants } from '../../../types';

interface PageWrapperProps extends StackProps {
  variant?: PageVariants;
  children: ReactNode;
}

export const PageWrapper = ({ variant = 'standard', children, ...rest }: PageWrapperProps) => {
  const variantSx = useMemo(() => {
    switch (variant) {
      case 'compact':
        return {
          sx: {
            marginX: {
              sm: 2,
              xs: 2,
            },
            marginY: 1,
            marginBottom: 0.5,
          },
        };
      case 'flexible':
        return {
          sx: {
            marginX: {
              sm: 0,
              xs: 2,
            },
            marginTop: 3,
            marginBottom: 3,
          },
        };
      case 'standard':
      default:
        return {
          sx: {
            marginX: {
              sm: 0,
              xs: 2,
            },
            marginY: 4,
            marginBottom: 4,
          },
        };
    }
  }, [variant]);

  return (
    <Stack
      direction={{
        sm: 'row',
        xs: 'row',
      }}
      justifyContent={'space-between'}
      alignItems={{
        md: 'center',
        xs: 'flex-start',
      }}
      flexWrap={'wrap'}
      {...variantSx}
      {...rest}
    >
      {children}
    </Stack>
  );
};
