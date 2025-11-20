import { Box, Stack, Typography } from '@mui/material';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../common/LayoutGrid/LayoutGridItem';

export const NewCrmInsights = () => {
  const insights = {
    numberOfEnquiries: '71',
    totalLending: '$ 1,672,864',
    totalCommission: '$ 49,327',
    activeLoans: '1',
  };

  return (
    <Stack spacing={1}>
      <Typography variant={'h4'}>Insights</Typography>
      <Box borderRadius={1} border={(theme) => `1px solid ${theme.palette.grey[300]}`} py={2}>
        <LayoutGrid container spacing={2}>
          <LayoutGridItem breakPoints={{ sm: 6, md: 3 }} textAlign={'center'}>
            <Typography variant="body2" color="text.secondary">
              Number of Enquiries
            </Typography>
            <Typography variant="h3">{insights.numberOfEnquiries} </Typography>
          </LayoutGridItem>
          <LayoutGridItem breakPoints={{ sm: 6, md: 3 }} textAlign={'center'}>
            <Typography variant="body2" color="text.secondary">
              Total Lending
            </Typography>
            <Typography variant="h3">{insights.totalLending} </Typography>
          </LayoutGridItem>
          <LayoutGridItem breakPoints={{ sm: 6, md: 3 }} textAlign={'center'}>
            <Typography variant="body2" color="text.secondary">
              Total Commission
            </Typography>
            <Typography variant="h3">{insights.totalCommission} </Typography>
          </LayoutGridItem>
          <LayoutGridItem breakPoints={{ sm: 6, md: 3 }} textAlign={'center'}>
            <Typography variant="body2" color="text.secondary">
              Active Loans
            </Typography>
            <Typography variant="h3">{insights.activeLoans} </Typography>
          </LayoutGridItem>
        </LayoutGrid>
      </Box>
    </Stack>
  );
};
