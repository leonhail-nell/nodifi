import { FeesAndInsuranceTable, LayoutGrid, LayoutGridItem, RequirementsTable } from '@/components';
import { Stack, Typography } from '@mui/material';

export interface FundingPositionTablesProps {
  loan: App.Enablement.Data.Responses.LoanDetailsData;
}
export const FundingPositionTables = ({ loan }: FundingPositionTablesProps) => {
  return (
    <Stack spacing={2}>
      <Typography variant={'h3'}>Funding Position</Typography>

      <LayoutGrid spacing={2}>
        {loan.fundingRequirementsData && (
          <LayoutGridItem xs={12} lg={4}>
            <RequirementsTable fundingRequirements={loan.fundingRequirementsData} />
          </LayoutGridItem>
        )}

        <LayoutGridItem xs={12} lg={!loan.isUnsecured ? 8 : 12}>
          <FeesAndInsuranceTable fundingInsurance={loan.fundingInsuranceData} />
        </LayoutGridItem>
      </LayoutGrid>
    </Stack>
  );
};
