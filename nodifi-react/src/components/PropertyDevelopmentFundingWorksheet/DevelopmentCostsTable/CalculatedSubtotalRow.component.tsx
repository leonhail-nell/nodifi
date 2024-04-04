import { CalculatedSubtotalRowProps } from '@/components';
import { formatCurrency } from '@/utils';
import { Stack, TableCell, TableRow, Typography } from '@mui/material';

export const CalculatedSubtotalRow = ({
  label,
  additionalLabel,
  value,
  showPadding = false,
}: CalculatedSubtotalRowProps) => {
  const DEFAULT_VALUE = 0;

  return (
    <TableRow>
      <TableCell sx={{ paddingLeft: showPadding ? 4 : 2 }}>
        <Stack direction={'row'} spacing={1}>
          <Typography variant={'body2'}>{label}</Typography>
          <Typography>{additionalLabel}</Typography>
        </Stack>
      </TableCell>
      <TableCell align={'right'}>
        <Typography variant={'body2'}>{formatCurrency(value?.totalCost ?? DEFAULT_VALUE, 0)}</Typography>
      </TableCell>
      <TableCell align={'right'}>
        <Typography variant={'body2'}>{formatCurrency(value?.contribution ?? DEFAULT_VALUE, 0)}</Typography>
      </TableCell>
      <TableCell align={'right'}>
        <Typography variant={'body2'}>{formatCurrency(value?.bankFunding ?? DEFAULT_VALUE, 0)}</Typography>
      </TableCell>
      <TableCell align={'right'}>
        <Typography variant={'body2'}>{formatCurrency(value?.perUnit ?? DEFAULT_VALUE, 0)}</Typography>
      </TableCell>
    </TableRow>
  );
};
