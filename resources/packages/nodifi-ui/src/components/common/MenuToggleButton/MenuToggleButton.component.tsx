import { Button, ButtonProps, Typography } from '@mui/material';
import { useMemo } from 'react';

export interface MenuButtonProps extends ButtonProps {
  data: string[];
}

export const MenuToggleButton = ({ data, onClick, ...rest }: MenuButtonProps) => {
  const dataText = useMemo(
    () => (data.length > 3 ? `${data.slice(0, 3).join(', ')}, +${data.length - 3}` : data.join(', ')),
    [data]
  );

  return (
    <Button onClick={onClick} {...rest}>
      <Typography sx={(theme) => ({ color: data.length ? 'inherit' : theme.palette.text.primary })}>
        <b>Referral Types:</b> {dataText ? dataText : `All`}
      </Typography>
    </Button>
  );
};
