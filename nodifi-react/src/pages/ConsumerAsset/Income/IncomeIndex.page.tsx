import { IncomeSummary, IncomeTable, PageActions, PageContent } from '@/components';
import { Add } from '@mui/icons-material';
import { Button, Stack, Typography } from '@mui/material';
import { intervalToDuration } from 'date-fns';
import { useNavigate } from 'react-router-dom';

export const IncomeIndex = () => {
  const navigate = useNavigate();

  return (
    <>
      <PageContent spacing={1}>
        <IncomeSummary
          totalEmployment={intervalToDuration({ start: '2019-05-01', end: '2021-10-01' })}
          totalMonthlyIncome={'$9,999,999.00'}
          showWarning={true}
        />

        <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
          <Typography variant="h5">Current Income</Typography>

          <Button variant={'contained'} startIcon={<Add />}>
            Income
          </Button>
        </Stack>

        <IncomeTable data={[]} />

        <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
          <Typography variant="h5">Previous Employment</Typography>

          <Button variant={'contained'} startIcon={<Add />}>
            Employment
          </Button>
        </Stack>

        <IncomeTable data={[]} />
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Next',
          onClick: () => navigate('../../assets-and-liabilities'),
        }}
        tertiaryAction={{
          text: 'Back',
          onClick: () => navigate('../../people'),
        }}
      />
    </>
  );
};
