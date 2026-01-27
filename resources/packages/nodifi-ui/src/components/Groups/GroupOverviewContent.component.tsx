import { Box, Stack, Typography } from '@mui/material';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { GroupApplicationsTable } from './GroupApplicationsTable.component';
import { GroupLoansTable } from './GroupLoansTable.component';

export const GroupOverviewContent = ({ data }: { data?: App.Crm.Collections.Data.Responses.CollectionData }) => {
  return (
    <Stack spacing={3}>
      <Box sx={{ width: { xs: '100%', sm: '50%' } }}>
        <Typography variant={'small'} whiteSpace={'pre-line'}>
          {data?.overview}
        </Typography>
      </Box>
      <Stack spacing={2}>
        <Typography variant={'h4'}>Deals</Typography>
        <LayoutGrid container breakPoints={{ xs: 12, sm: 6, md: 3, lg: 2 }}>
          <Stack>
            <Typography variant={'body2'} color={'textSecondary'}>
              Number of Enquiries
            </Typography>
            <Typography variant={'h3'}>{data?.numberOfEnquiries}</Typography>
          </Stack>
          <Stack>
            <Typography variant={'body2'} color={'textSecondary'}>
              Total Lending
            </Typography>
            <Typography variant={'h3'}>{data?.totalLending.currency}</Typography>
          </Stack>
          <Stack>
            <Typography variant={'body2'} color={'textSecondary'}>
              Total Commission
            </Typography>
            <Typography variant={'h3'}>{data?.totalCommission.currency}</Typography>
          </Stack>
          <Stack>
            <Typography variant={'body2'} color={'textSecondary'}>
              Active Loans
            </Typography>
            <Typography variant={'h3'}>{data?.activeLoans}</Typography>
          </Stack>
        </LayoutGrid>
      </Stack>
      {data?.applications !== undefined && data?.applications.length > 0 && (
        <GroupApplicationsTable applications={data?.applications} />
      )}
      {data?.loans !== undefined && data.loans.length > 0 && <GroupLoansTable loans={data?.loans} />}
    </Stack>
  );
};
