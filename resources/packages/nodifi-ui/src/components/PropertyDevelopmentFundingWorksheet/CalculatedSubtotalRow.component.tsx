import { Stack, TableCell, TableRow, Typography } from '@mui/material';
import { formatCurrency } from '@nodifi/utils';

interface CalculatedSubtotalRowProps {
  label: string;
  additionalLabel?: string;
  value?: App.Calculators.PropertyDevelopmentFundingWorksheets.Data.IndividualSubtotal;
  showPadding?: boolean;
}

export const CalculatedSubtotalRow = ({
  label,
  additionalLabel,
  value,
  showPadding = false,
}: CalculatedSubtotalRowProps) => {
  return (
    <TableRow>
      <TableCell sx={{ paddingLeft: showPadding ? 4 : 2 }}>
        <Stack direction={'row'} spacing={1}>
          <Typography variant={'body2'}>{label}</Typography>
          <Typography>{additionalLabel}</Typography>
        </Stack>
      </TableCell>
      <TableCell align={'right'}>
        <Typography variant={'body2'}>{value?.totalCost?.currency ?? formatCurrency(0, 0)}</Typography>
      </TableCell>
      <TableCell align={'right'}>
        <Typography variant={'body2'}>{value?.contributions?.currency ?? formatCurrency(0, 0)}</Typography>
      </TableCell>
      <TableCell align={'right'}>
        <Typography variant={'body2'}>{value?.bankFunding?.currency ?? formatCurrency(0, 0)}</Typography>
      </TableCell>
      <TableCell align={'right'}>
        <Typography variant={'body2'}>{value?.perUnit?.currency ?? formatCurrency(0, 0)}</Typography>
      </TableCell>
    </TableRow>
  );
};
