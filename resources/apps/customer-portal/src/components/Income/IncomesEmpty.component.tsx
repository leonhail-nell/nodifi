import Add from '@mui/icons-material/Add';
import { Button, Stack, Typography } from '@mui/material';

type IncomesEmptyProps = {
  onAddIncome: () => void;
};

export const IncomesEmpty = ({ onAddIncome }: IncomesEmptyProps) => {
  return (
    <Stack spacing={2} alignItems={'flex-start'} justifyContent={'center'}>
      <Typography variant={'h3'} color={'textSecondary'}>
        No Income Added
      </Typography>

      <Typography color={'textSecondary'}>
        Please provide{' '}
        <Typography component={'span'} variant={'body2'}>
          3 years of income
        </Typography>
        {' and '}
        <Typography component={'span'} variant={'body2'}>
          employment history.
        </Typography>
      </Typography>

      <Button startIcon={<Add />} onClick={onAddIncome} variant={'contained'}>
        Income
      </Button>
    </Stack>
  );
};
