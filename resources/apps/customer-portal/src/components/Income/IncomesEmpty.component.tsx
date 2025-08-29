import { paths } from '@/routes/paths';
import Add from '@mui/icons-material/Add';
import { Button, Stack, Typography } from '@mui/material';
import { useNavigate } from 'react-router-dom';

type IncomesEmptyProps = {
  applicationId: string;
  personId: string;
};

export const IncomesEmpty = ({ applicationId, personId }: IncomesEmptyProps) => {
  const navigate = useNavigate();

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

      <Button
        startIcon={<Add />}
        onClick={() => navigate(paths.applications.application.individual.income.create.href(applicationId, personId))}
        variant={'contained'}
      >
        Income
      </Button>
    </Stack>
  );
};
