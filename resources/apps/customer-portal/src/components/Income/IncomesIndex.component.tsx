import Add from '@mui/icons-material/Add';
import { Button, Stack, Typography } from '@mui/material';
import { NodifiEnumKindsIncome } from '@nodifi/types';
import { KeyValue, LayoutGrid, LayoutGridItem, StyledListItem } from '@nodifi/ui';
import { useCallback, useMemo } from 'react';

type IncomesIndexProps = {
  incomeData?: App.ApplicationForms.Incomes.Data.Responses.IncomeOverviewData;
  onAddIncome: () => void;
  onEditIncome: (incomeId: string) => void;
};

export const IncomesIndex = ({ incomeData, onAddIncome, onEditIncome }: IncomesIndexProps) => {
  const hasCurrentIncome = useMemo(() => (incomeData?.currentIncomes?.length ?? 0) > 0, [incomeData]);
  const hasPreviousIncome = useMemo(() => (incomeData?.previousIncomes?.length ?? 0) > 0, [incomeData]);

  const incomeSubtitle = useCallback((income: App.ApplicationForms.Incomes.Data.Responses.IncomeData) => {
    const dateRange = income.dateRange ?? 'No Start Date';

    if (income.kind?.id === NodifiEnumKindsIncome.SelfEmployed && income.businessName !== '') {
      return `${dateRange} • ${income.businessName}`;
    }

    if (income.kind?.id === NodifiEnumKindsIncome.PAYGEmployment && income.employerName !== '') {
      return `${dateRange} • ${income.employerName}`;
    }

    return dateRange;
  }, []);

  return (
    <Stack spacing={2}>
      <Typography>
        Please provide{' '}
        <Typography component={'span'} variant={'body2'}>
          3 years of income
        </Typography>
        {' and '}
        <Typography component={'span'} variant={'body2'}>
          employment history.
        </Typography>
      </Typography>

      <LayoutGrid container spacing={3} breakPoints={{ xs: 6, sm: 4 }}>
        <KeyValue keyText={'Total History'} valueText={incomeData?.totalEmploymentHistory} />
        <KeyValue keyText={'Monthly Income'} valueText={incomeData?.totalMonthlyIncome.currency} />

        <LayoutGridItem
          sx={{ display: 'flex', justifyContent: { xs: 'flex-start', sm: 'flex-end' }, alignItems: 'center' }}
          breakPoints={{ xs: 12, sm: 4 }}
        >
          <Button startIcon={<Add />} onClick={onAddIncome} variant={'contained'}>
            Add
          </Button>
        </LayoutGridItem>
      </LayoutGrid>

      <LayoutGrid container rowSpacing={1.5} columnSpacing={3} breakPoints={{ xs: 12, md: 6 }}>
        <Stack flex={1} spacing={1.5}>
          <Typography variant={'h4'}>Current Income</Typography>

          <Stack>
            {hasCurrentIncome ? (
              incomeData?.currentIncomes?.map((income, index) => (
                <StyledListItem
                  key={income.id}
                  title={income.kind?.name || 'Unknown Income'}
                  subtitle={incomeSubtitle(income)}
                  secondaryTitle={`${income.monthlyAmount?.currency || '$0.00'} /mth`}
                  onClick={() => onEditIncome(income.id)}
                  isLastRow={index === incomeData.currentIncomes.length - 1}
                />
              ))
            ) : (
              <Typography color={'textSecondary'}>No current income available.</Typography>
            )}
          </Stack>
        </Stack>

        {hasPreviousIncome && (
          <Stack flex={1} spacing={1.5}>
            <Typography variant={'h4'}>Employment History</Typography>

            <Stack>
              {incomeData?.previousIncomes?.map((income, index) => (
                <StyledListItem
                  key={income.id}
                  title={income.kind?.name || 'Unknown Income'}
                  subtitle={incomeSubtitle(income)}
                  onClick={() => onEditIncome(income.id)}
                  isLastRow={index === incomeData.previousIncomes.length - 1}
                />
              ))}
            </Stack>
          </Stack>
        )}
      </LayoutGrid>
    </Stack>
  );
};
