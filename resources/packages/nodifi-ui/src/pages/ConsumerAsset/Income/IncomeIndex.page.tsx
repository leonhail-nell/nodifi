import { IncomeSummary, IncomeTable, PageActions, PageContent } from '@/components';
import { useApplicant, useIncome } from '@/hooks';
import { NodifiEnumValuesIncomeSituation } from '@/types/enums';
import { Add } from '@mui/icons-material';
import { Button, Stack, Typography } from '@mui/material';
import { Link, useNavigate, useParams } from 'react-router-dom';

export const IncomeIndex = () => {
  const navigate = useNavigate();
  const { application, person } = useParams();
  const { data, isLoading } = useApplicant(application, person, { useErrorBoundary: true });
  const { data: incomeData } = useIncome(application, person, { useErrorBoundary: true });

  return (
    <>
      <PageContent spacing={1} isLoading={isLoading}>
        <IncomeSummary
          totalEmployment={data?.totalEmploymentHistory}
          totalMonthlyIncome={data?.totalMonthlyIncome.currency}
          showWarning={true}
        />

        <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
          <Typography variant="h5">Current Income</Typography>

          <Link to={'./create'} state={{ situation: NodifiEnumValuesIncomeSituation.Current }}>
            <Button variant={'contained'} startIcon={<Add />}>
              Income
            </Button>
          </Link>
        </Stack>

        <IncomeTable data={incomeData?.current} />

        <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
          <Typography variant="h5">Previous Employment</Typography>

          <Link to={'./create'} state={{ situation: NodifiEnumValuesIncomeSituation.Previous }}>
            <Button variant={'contained'} startIcon={<Add />}>
              Employment
            </Button>
          </Link>
        </Stack>

        <IncomeTable data={incomeData?.previous} />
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
