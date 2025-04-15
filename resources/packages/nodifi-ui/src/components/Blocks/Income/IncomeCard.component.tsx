import { Stack, Typography } from '@mui/material';
import SvgIcon from '@mui/material/SvgIcon';
import { createElement } from 'react';

type IncomeCardProps = {
  title: string;
  value: string;
  icon: typeof SvgIcon;
};

export const IncomeCard = ({ title, value, icon }: IncomeCardProps) => {
  return (
    <Stack
      spacing={2}
      sx={(theme) => ({
        border: theme.palette.grey[300],
        borderWidth: 1,
        borderStyle: 'solid',
        padding: 2,
        borderRadius: 1,
        flexBasis: 270,
        alignItems: 'center',
        flexDirection: 'row',
      })}
    >
      {createElement(icon, { fontSize: 'large' })}

      <Stack>
        <Typography variant={'h6'}>{title}</Typography>
        <Typography textTransform={'capitalize'}>{value}</Typography>
      </Stack>
    </Stack>
  );
};
