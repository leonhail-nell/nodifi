import { FeesAndInsuranceTable, LayoutGrid, LayoutGridItem, RequirementsTable } from '@/components';
import { LoanType } from '@/constants';
import { Stack, Typography } from '@mui/material';
import { useMemo } from 'react';

export interface FundingPositionTablesProps {
  loan: App.Data.Applications.LoanData;
}
export const FundingPositionTables = ({ loan }: FundingPositionTablesProps) => {
  const isSecured = useMemo(() => loan.loanType !== LoanType.Unsecured, [loan.loanType]);

  return (
    <Stack spacing={2}>
      <Typography variant={'h3'}>Funding Position</Typography>

      <LayoutGrid spacing={2}>
        {isSecured && (
          <LayoutGridItem xs={12} lg={4}>
            <RequirementsTable loan={loan} />
          </LayoutGridItem>
        )}

        <LayoutGridItem xs={12} lg={isSecured ? 8 : 12}>
          <FeesAndInsuranceTable loan={loan} />
        </LayoutGridItem>
      </LayoutGrid>
    </Stack>
  );
};
