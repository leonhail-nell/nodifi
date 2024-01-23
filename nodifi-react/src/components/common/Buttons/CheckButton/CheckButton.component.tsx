import { palette } from '@/themes';
import { Button, Checkbox, Stack, Typography } from '@mui/material';
import { grey } from '@mui/material/colors';
import { ComponentProps, useState } from 'react';

export interface CheckButtonProps extends ComponentProps<typeof Button> {
  title: string;
  subtitle: string;
  flexGrow?: number;
}

export const CheckButton = ({ title, subtitle, flexGrow, ...rest }: CheckButtonProps) => {
  const [checked, setChecked] = useState(false);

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
      onClick={() => setChecked(!checked)}
    >
      <Stack justifyContent={'center'}>
        <Typography variant="label" lineHeight={1.2} textAlign={'left'}>
          {title}
        </Typography>

        {subtitle && (
          <Typography variant="small" lineHeight={1.2} textAlign={'left'}>
            Secondary Details
          </Typography>
        )}
      </Stack>
    </Button>
  );
};
