import { Skeleton, Stack, StackProps, Typography } from '@mui/material';
import { ComponentPropsWithoutRef } from 'react';

export interface KeyValueProps extends StackProps {
  keyText?: string | number | null;
  valueText?: string | number | null;
  showSkeleton?: boolean;
  isLoading?: boolean;
  keyProps?: ComponentPropsWithoutRef<typeof Typography>;
  valueProps?: ComponentPropsWithoutRef<typeof Typography>;
}

export const KeyValue = ({
  keyText,
  valueText,
  showSkeleton,
  isLoading,
  keyProps,
  valueProps,
  ...rest
}: KeyValueProps) => {
  const value = !valueText || valueText === '' ? '-' : valueText || <>&nbsp;</>;

  return (
    <Stack {...rest}>
      <Typography {...keyProps} color={(theme) => theme.palette.text.secondary}>
        {keyText || <>&nbsp;</>}
      </Typography>
      <Typography {...valueProps} color={(theme) => theme.palette.text.primary} fontWeight={500}>
        {showSkeleton && isLoading ? <Skeleton /> : value}
      </Typography>
    </Stack>
  );
};
