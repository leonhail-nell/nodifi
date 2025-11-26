import { Alert, Box, Stack, Typography } from '@mui/material';
import {
  IndividualApplicationsTable,
  IndividualBirthdayAlert,
  IndividualLoansTable,
  IndividualPersonalDetails,
  IndividualRelatedApplicationsTable,
  LayoutGrid,
  LayoutGridItem,
  NewCrmHeading,
  NewCrmTabs,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  SoleTraderBusinessDetails,
  useGetIndividualHome,
  useValidatedParams,
} from '@nodifi/ui';

const Home = () => {
  const { individual } = useValidatedParams('individual');
  const { data, isFetching } = useGetIndividualHome(individual);

  if (!data || isFetching) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer disableGutters={false}>
      <PageHeader>
        <NewCrmHeading />
      </PageHeader>
      <PageContent spacing={2}>
        <Stack direction="row" justifyContent="space-between" sx={{ borderBottom: 1, borderColor: 'divider' }}>
          <NewCrmTabs />
        </Stack>
        <Stack spacing={1}>
          {data.isArchived && (
            <Alert severity="warning">
              <Typography variant="body2">
                This user is currently archived, to un-archive edit their details.
              </Typography>
            </Alert>
          )}
          {data.firstName && data.dateOfBirth && (
            <IndividualBirthdayAlert firstName={data.firstName} dateOfBirth={data.dateOfBirth} />
          )}
        </Stack>
        <Stack spacing={1}>
          <Typography variant={'h4'}>Insights</Typography>
          <Box borderRadius={1} border={(theme) => `1px solid ${theme.palette.grey[300]}`} py={2}>
            <LayoutGrid container spacing={2}>
              <LayoutGridItem breakPoints={{ sm: 6, md: 3 }} textAlign={'center'}>
                <Typography variant="body2" color="text.secondary">
                  Number of Enquiries
                </Typography>
                <Typography variant="h3">{data.numberOfEnquiries} </Typography>
              </LayoutGridItem>
              <LayoutGridItem breakPoints={{ sm: 6, md: 3 }} textAlign={'center'}>
                <Typography variant="body2" color="text.secondary">
                  Total Lending
                </Typography>
                <Typography variant="h3">{data.totalLending.currency} </Typography>
              </LayoutGridItem>
              <LayoutGridItem breakPoints={{ sm: 6, md: 3 }} textAlign={'center'}>
                <Typography variant="body2" color="text.secondary">
                  Total Commission
                </Typography>
                <Typography variant="h3">{data.totalCommission.currency} </Typography>
              </LayoutGridItem>
              <LayoutGridItem breakPoints={{ sm: 6, md: 3 }} textAlign={'center'}>
                <Typography variant="body2" color="text.secondary">
                  Active Loans
                </Typography>
                <Typography variant="h3">{data.activeLoans} </Typography>
              </LayoutGridItem>
            </LayoutGrid>
          </Box>
        </Stack>

        <IndividualPersonalDetails address={data.address} dateOfBirth={data.dateOfBirth} />
        {data.isSoleTrader && (
          <SoleTraderBusinessDetails
            abn={data.abn}
            tradingName={data.tradingName}
            abnStartDate={data.abnStartDate}
            gstRegisteredDate={data.gstRegisteredDate}
            businessAddress={data.businessAddress}
          />
        )}

        {data.applications.length > 0 && <IndividualApplicationsTable applications={data.applications} />}
        {data.loans.length > 0 && <IndividualLoansTable loans={data.loans} />}
        {data.relatedApplications.length > 0 && (
          <IndividualRelatedApplicationsTable applications={data.relatedApplications} />
        )}
      </PageContent>
    </PageContainer>
  );
};

export default Home;
