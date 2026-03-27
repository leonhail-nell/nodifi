import { IconButton, Skeleton, Stack, StackProps, SvgIcon, Typography } from '@mui/material';
import { ComponentPropsWithoutRef, MouseEvent, ReactNode, useMemo } from 'react';
import { IconTile } from './IconTile.component';

interface KeyValueProps extends StackProps {
  keyText?: string | number | null;
  valueText?: ReactNode;
  showSkeleton?: boolean;
  isLoading?: boolean;
  valueEndIcon?: ReactNode;
  onClickEndIcon?: (event: MouseEvent<HTMLElement>) => void;
  keyProps?: ComponentPropsWithoutRef<typeof Typography>;
  valueProps?: ComponentPropsWithoutRef<typeof Typography>;
  icon?: typeof SvgIcon;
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
  icon,
  ...rest
}: KeyValueProps) => {
  const renderValue = useMemo(() => {
    if (isLoading && showSkeleton) {
      return (
        <Typography {...valueProps} sx={{ color: (theme) => theme.palette.text.primary }} fontWeight={500}>
          <Skeleton />
        </Typography>
      );
    }
    if (!valueText || valueText === '' || typeof valueText === 'string' || typeof valueText === 'number') {
      return (
        <Typography {...valueProps} sx={{ color: (theme) => theme.palette.text.primary }} fontWeight={500}>
          {valueText || '—'}
        </Typography>
      );
    }
    return valueText;
  }, [isLoading, showSkeleton, valueText, valueProps]);

  return (
    <Stack
      direction={icon ? 'row' : 'column'}
      spacing={icon ? 1 : 0}
      alignItems={icon ? 'center' : 'flex-start'}
      {...rest}
    >
      {icon && (
        <IconTile
          icon={icon}
          bgColour={'grey.200'}
          iconColour={'primary'}
          width={'32px'}
          height={'32px'}
          iconSize="small"
        />
      )}
      <Stack direction={'column'} sx={{ flex: icon ? 1 : undefined }}>
        <Typography {...keyProps} sx={{ color: (theme) => theme.palette.text.secondary }}>
          {keyText || <>&nbsp;</>}
        </Typography>
        <Stack direction={'row'} alignItems={'center'} spacing={0.5}>
          {renderValue}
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
    </Stack>
  );
};
