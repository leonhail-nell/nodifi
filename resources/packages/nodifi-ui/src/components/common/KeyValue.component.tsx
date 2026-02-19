import { IconButton, Skeleton, Stack, StackProps, Typography } from '@mui/material';
import { ComponentPropsWithoutRef, MouseEvent, ReactNode } from 'react';

interface KeyValueProps extends StackProps {
  keyText?: string | number | null;
  valueText?: string | number | null;
  showSkeleton?: boolean;
  isLoading?: boolean;
  valueEndIcon?: ReactNode;
  onClickEndIcon?: (event: MouseEvent<HTMLElement>) => void;
  keyProps?: ComponentPropsWithoutRef<typeof Typography>;
  valueProps?: ComponentPropsWithoutRef<typeof Typography>;
}

export const KeyValue = ({
  keyText,
  valueText,
  showSkeleton,
  isLoading,
  valueEndIcon,
  onClickEndIcon,
  keyProps,
  valueProps,
  ...rest
}: KeyValueProps) => {
  const value = !valueText || valueText === '' ? '-' : valueText || <>&nbsp;</>;

  return (
    <Stack {...rest}>
      <Typography {...keyProps} sx={{ color: (theme) => theme.palette.text.secondary }}>
        {keyText || <>&nbsp;</>}
      </Typography>
      <Stack direction={'row'} alignItems={'center'} spacing={0.5}>
        <Typography {...valueProps} sx={{ color: (theme) => theme.palette.text.primary }} fontWeight={500}>
          {showSkeleton && isLoading ? <Skeleton /> : value}
        </Typography>
        {valueEndIcon && (
          <IconButton
            onClick={onClickEndIcon}
            sx={{
              padding: 0.3,
              borderRadius: 0.5,
              '.MuiSvgIcon-root': {
                fontSize: '1rem',
              },
            }}
          >
            {valueEndIcon}
          </IconButton>
        )}
      </Stack>
    </Stack>
  );
};
