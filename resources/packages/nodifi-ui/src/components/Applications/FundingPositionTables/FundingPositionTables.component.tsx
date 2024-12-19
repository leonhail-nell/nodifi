import { FeesAndInsuranceTable, LayoutGrid, LayoutGridItem, RequirementsTable } from '@/components';
import { useGetLoanSpecificDetails } from '@/hooks';
import { Stack, Typography } from '@mui/material';
import { useParams } from 'react-router-dom';

export const FundingPositionTables = () => {
  const { application } = useParams();
  const { data: loanDetails } = useGetLoanSpecificDetails(application, { useErrorBoundary: true });

  return (
    <Stack spacing={2}>
      <Typography variant={'h3'}>Funding Position</Typography>

      <LayoutGrid spacing={2}>
        {loanDetails?.fundingRequirementsData && (
          <LayoutGridItem size={{ xs: 12, lg: 4 }}>
            <RequirementsTable fundingRequirements={loanDetails?.fundingRequirementsData} />
          </LayoutGridItem>
        )}

        <LayoutGridItem size={{ xs: 12, lg: !loanDetails?.isUnsecured ? 8 : 12 }}>
          <FeesAndInsuranceTable fundingInsurance={loanDetails?.fundingInsuranceData} />
        </LayoutGridItem>
      </LayoutGrid>
    </Stack>
  );
};
