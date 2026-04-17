import { Stack, Typography } from '@mui/material';
import { useParams } from 'react-router';
import { useGetLoanSpecificDetails } from '../../../hooks';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../../common/LayoutGrid/LayoutGridItem';
import { FeesAndInsuranceTable } from './FeesAndInsuranceTable.component';
import { RequirementsTable } from './RequirementsTable.component';

export const FundingPositionTables = () => {
  const { application } = useParams();
  const { data: loanDetails } = useGetLoanSpecificDetails(application, { throwOnError: true });

  return (
    <Stack spacing={2}>
      <Typography variant={'h3'}>Funding Position</Typography>

      <LayoutGrid spacing={2}>
        {loanDetails?.fundingRequirementsData && (
          <LayoutGridItem size={{ xs: 12, lg: 4 }}>
            <RequirementsTable
              fundingRequirements={loanDetails?.fundingRequirementsData}
              productType={loanDetails?.productType}
            />
          </LayoutGridItem>
        )}

        <LayoutGridItem size={{ xs: 12, lg: !loanDetails?.isUnsecured ? 8 : 12 }}>
          <FeesAndInsuranceTable
            fundingInsurance={loanDetails?.fundingInsuranceData}
            productType={loanDetails?.productType}
          />
        </LayoutGridItem>
      </LayoutGrid>
    </Stack>
  );
};
