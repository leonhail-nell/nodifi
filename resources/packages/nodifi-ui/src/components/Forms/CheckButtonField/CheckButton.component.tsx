import { useCheckButtonGroupContext } from '@/components';
import { palette } from '@/themes';
import { Button, Checkbox, Stack, Typography } from '@mui/material';
import { grey } from '@mui/material/colors';
import { ComponentProps, useMemo } from 'react';

export interface CheckButtonProps extends Omit<ComponentProps<typeof Button>, 'value'> {
  value: string;
  title: string;
  subtitle?: string;
  flexGrow?: number;
}

export const CheckButton = ({ value, title, subtitle, flexGrow, ...rest }: CheckButtonProps) => {
  const { value: contextValue, onChange } = useCheckButtonGroupContext();

  const checked = useMemo(() => contextValue.includes(value), [contextValue, value]);

  return (
    <Button
      variant="outlined"
      startIcon={<Checkbox sx={{ padding: 0, paddingRight: 1.5 }} checked={checked} />}
      {...rest}
      sx={(theme) => ({
        justifyContent: 'flex-start',
        paddingY: 1.5,
        paddingX: 1.5,
        borderColor: checked ? theme.palette.primary.main : grey[300],
        color: palette.light.text.primary,
        '& .MuiButton-startIcon': { flexShrink: 0, marginX: 0 },
        flexGrow,
      })}
      onClick={(e) => onChange?.(e, value)}
    >
      <Stack justifyContent={'center'}>
        <Typography variant="label" lineHeight={1.2} textAlign={'left'} textTransform={'capitalize'}>
          {title}
        </Typography>

        {subtitle && (
          <Typography variant="small" lineHeight={1.2} textAlign={'left'}>
            {subtitle}
          </Typography>
        )}
      </Stack>
    </Button>
  );
};
