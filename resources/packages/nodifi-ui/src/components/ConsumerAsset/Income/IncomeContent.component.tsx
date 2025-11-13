import Add from '@mui/icons-material/Add';
import { Button, Stack, Typography } from '@mui/material';
import { NodifiInsights, NodifiInsightsItem } from '@nodifi/insights';
import { InsightsEnumsInsightType, NodifiEnumValuesIncomeSituation } from '@nodifi/types';
import { useCallback } from 'react';
import { Link, useNavigate, useParams } from 'react-router-dom';
import { useFeatureAccess, useIncomes } from '../../../hooks';
import { InsightsThemeProvider } from '../../../themes';
import { IncomeSummary } from '../../Blocks/Income/IncomeSummary.component';
import { IncomeTable } from '../../Blocks/Income/IncomeTable.component';
import { PageLoader } from '../../common/Page/PageLoader';

export const IncomeContent = () => {
  const navigate = useNavigate();
  const { application, person } = useParams();
  const { data: incomeData, isFetching } = useIncomes(application, person, { useErrorBoundary: true });
  const { isAccessible } = useFeatureAccess();

  const showPrevious =
    incomeData?.previousIncomes.length ||
    (incomeData?.hasSufficientEmploymentHistory === false && incomeData.currentIncomes.length >= 1);

  const handleClickIncomeRow = useCallback(
    (row: App.ApplicationForms.Incomes.Data.Responses.IncomeData) =>
      row.isMissingIncomePeriod
        ? navigate(`./create`, { state: { firstReported: row.startDate, isMissingIncomePeriod: true } })
        : navigate(`./${row.id}`),
    [navigate]
  );

  const handleClickEmploymentRow = useCallback(
    (row: App.ApplicationForms.Incomes.Data.Responses.IncomeData) =>
      row.isMissingIncomePeriod
        ? navigate(`./employment/create`, {
            state: { firstReported: row.startDate, lastReported: row.endDate, isMissingIncomePeriod: true },
          })
        : navigate(`./employment/${row.id}`),
    [navigate]
  );

  const handleAcceptInsight = useCallback(
    (insight?: NodifiInsightsItem) => {
      const name = insight?.items?.find((item) => item.label === 'Name')?.value;
      const occupation = insight?.items?.find((item) => item.label === 'Occupation')?.value;
      const status = insight?.items?.find((item) => item.label === 'Status')?.value;
      const firstReported = insight?.items?.find((item) => item.label === 'First Reported')?.value;
      const lastReported = insight?.items?.find((item) => item.label === 'Last Reported')?.value;

      return navigate(`./create`, { state: { name, occupation, status, firstReported, lastReported } });
    },
    [navigate]
  );

  if (isFetching) {
    return <PageLoader isLoading />;
  }

  return (
    <Stack spacing={1}>
      <IncomeSummary
        totalEmployment={incomeData?.totalEmploymentHistory}
        totalMonthlyIncome={incomeData?.totalMonthlyIncome.currency}
      />

      {isAccessible('applicationInsights') && (
        <InsightsThemeProvider>
          <NodifiInsights
            tooltip="Income insights from Equifax Data"
            application={application}
            filter={(insight) => insight?.forId === person}
            config={[
              {
                type: InsightsEnumsInsightType.Employment,
                onAccept: handleAcceptInsight,
                items: [
                  {
                    fieldId: 'name',
                    label: 'Name',
                  },
                  {
                    fieldId: 'occupation',
                    label: 'Occupation',
                  },
                  {
                    fieldId: 'status',
                    label: 'Status',
                  },
                  {
                    fieldId: 'firstReportedAt',
                    label: 'First Reported',
                  },
                  {
                    fieldId: 'lastReportedAt',
                    label: 'Last Reported',
                  },
                ],
              },
            ]}
          />
        </InsightsThemeProvider>
      )}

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
    </Stack>
  );
};
