import { Stack, Typography } from '@mui/material';
import { grey } from '@mui/material/colors';
import { ComponentProps } from 'react';

export interface ExpenseHeadingProps extends ComponentProps<typeof Stack> {
  title: string;
  value: string;
  background?: boolean;
}

export const ExpenseHeading = ({ title, value, background = false, ...rest }: ExpenseHeadingProps) => {
  return (
    <Stack
      direction={'row'}
      spacing={{ xs: 1, sm: 0 }}
      justifyContent={'space-between'}
      alignItems={'center'}
      paddingY={1.5}
      paddingX={2}
      {...(background && { bgcolor: grey[100] })}
      {...rest}
    >
      <Typography variant="body2">{title}</Typography>

      <Typography variant="body2">{value}</Typography>
    </Stack>
  );
};
