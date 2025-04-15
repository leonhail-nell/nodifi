import Add from '@mui/icons-material/Add';
import { Button, Stack, Typography } from '@mui/material';
import { NodifiEnumValuesIncomeSituation } from '@nodifi/types';
import { useCallback } from 'react';
import { Link, useNavigate, useParams } from 'react-router-dom';
import { IncomeSummary, IncomeTable, PageActions, PageContent } from '../../../components';
import { useIncomes } from '../../../hooks';

type IncomeIndexProps = {
  backButtonProps: {
    to: string;
    label?: string;
  };
  nextButtonProps: {
    to: string;
    label?: string;
  };
};

export const IncomeIndex = ({ backButtonProps, nextButtonProps }: IncomeIndexProps) => {
  const navigate = useNavigate();
  const { application, person } = useParams();
  const { data: incomeData, isFetching } = useIncomes(application, person, { useErrorBoundary: true });

  const showPrevious =
    incomeData?.previousIncomes.length ||
    (incomeData?.hasSufficientEmploymentHistory === false && incomeData.currentIncomes.length >= 1);

  const handleClickIncomeRow = useCallback(
    (id: string) => {
      navigate(`./${id}`);
    },
    [navigate]
  );

  const handleClickEmploymentRow = useCallback(
    (id: string) => {
      navigate(`./employment/${id}`);
    },
    [navigate]
  );

  return (
    <>
      <PageContent spacing={1} isLoading={isFetching}>
        <IncomeSummary
          totalEmployment={incomeData?.totalEmploymentHistory}
          totalMonthlyIncome={incomeData?.totalMonthlyIncome.currency}
        />

        <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
          <Typography variant="h5">Current Income</Typography>

          <Link to={'./create'}>
            <Button variant={'contained'} startIcon={<Add />}>
              Income
            </Button>
          </Link>
        </Stack>

        <IncomeTable
          data-testid={'current-income-table'}
          data={incomeData?.currentIncomes}
          onClick={handleClickIncomeRow}
          situation={NodifiEnumValuesIncomeSituation.Current}
        />

        {showPrevious && (
          <>
            <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
              <Typography variant="h5">Previous Employment</Typography>

              <Link to={'./employment/create'}>
                <Button variant={'contained'} startIcon={<Add />}>
                  Employment
                </Button>
              </Link>
            </Stack>

            <IncomeTable
              data-testid={'previous-income-table'}
              data={incomeData?.previousIncomes}
              onClick={handleClickEmploymentRow}
              situation={NodifiEnumValuesIncomeSituation.Previous}
            />
          </>
        )}
      </PageContent>

      <PageActions
        primaryAction={{
          text: nextButtonProps.label ?? 'Next',
          onClick: () => navigate(nextButtonProps.to),
        }}
        tertiaryAction={{
          text: backButtonProps.label ?? 'Back',
          onClick: () => navigate(backButtonProps.to),
        }}
      />
    </>
  );
};
