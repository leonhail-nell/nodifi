import CakeOutlined from '@mui/icons-material/CakeOutlined';
import RecentActorsOutlinedIcon from '@mui/icons-material/RecentActorsOutlined';
import { Box, Stack, Typography } from '@mui/material';
import { individuals as paths } from '@nodifi/paths/shared/individuals.paths';
import {
  IndividualApplicationsTable,
  IndividualLoansTable,
  IndividualPersonalDetails,
  IndividualRelatedApplicationsTable,
  LayoutGrid,
  LayoutGridItem,
  NewCrmHeading,
  NewCrmTabs,
  PageAlert,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  SoleTraderBusinessDetails,
  useGetDuplicateIndividuals,
  useGetIndividualHome,
  useValidatedParams,
} from '@nodifi/ui';
import { getBirthdayMessage } from '@nodifi/utils';
import { useMemo } from 'react';
import { useNavigate } from 'react-router';

const Home = () => {
  const { individual } = useValidatedParams('individual');
  const navigate = useNavigate();
  const { data: individualData, isFetching, isSuccess } = useGetIndividualHome(individual);

  const { data: duplicatesData } = useGetDuplicateIndividuals({
    firstName: individualData?.firstName,
    ...(individualData?.lastName && { lastName: individualData.lastName }),
    ...(individualData?.phone && { phone: individualData.phone }),
    ...(individualData?.email && { email: individualData.email }),
  });

  const birthdayMessage = useMemo(
    () => isSuccess && getBirthdayMessage(individualData.firstName, individualData.dateOfBirth),
    [isSuccess, individualData]
  );

  if (!individualData || isFetching) {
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
          {individualData.isArchived && (
            <PageAlert
              severity="warning"
              label={'This user is currently archived, to un-archive edit their details.'}
            />
          )}
          {!!birthdayMessage && <PageAlert severity="info" icon={<CakeOutlined />} label={birthdayMessage} />}
          {!!duplicatesData && duplicatesData.length > 0 && (
            <PageAlert
              severity="info"
              icon={<RecentActorsOutlinedIcon />}
              label={'Potential duplicate contacts found, please review contacts to remove duplicates.'}
              primaryAction={{
                text: 'View',
                onClick: () => navigate(paths.individuals.individual.duplicates.href(individual)),
              }}
            />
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
                <Typography variant="h3">{individualData.numberOfEnquiries} </Typography>
              </LayoutGridItem>
              <LayoutGridItem breakPoints={{ sm: 6, md: 3 }} textAlign={'center'}>
                <Typography variant="body2" color="text.secondary">
                  Total Lending
                </Typography>
                <Typography variant="h3">{individualData.totalLending.currency} </Typography>
              </LayoutGridItem>
              <LayoutGridItem breakPoints={{ sm: 6, md: 3 }} textAlign={'center'}>
                <Typography variant="body2" color="text.secondary">
                  Total Commission
                </Typography>
                <Typography variant="h3">{individualData.totalCommission.currency} </Typography>
              </LayoutGridItem>
              <LayoutGridItem breakPoints={{ sm: 6, md: 3 }} textAlign={'center'}>
                <Typography variant="body2" color="text.secondary">
                  Active Loans
                </Typography>
                <Typography variant="h3">{individualData.activeLoans} </Typography>
              </LayoutGridItem>
            </LayoutGrid>
          </Box>
        </Stack>
        <IndividualPersonalDetails address={individualData.address} dateOfBirth={individualData.dateOfBirth} />
        {individualData.isSoleTrader && (
          <SoleTraderBusinessDetails
            abn={individualData.abn}
            tradingName={individualData.tradingName}
            abnStartDate={individualData.abnStartDate}
            gstRegisteredDate={individualData.gstRegisteredDate}
            businessAddress={individualData.businessAddress}
          />
        )}
        {individualData.applications.length > 0 && (
          <IndividualApplicationsTable applications={individualData.applications} />
        )}
        {individualData.loans.length > 0 && <IndividualLoansTable loans={individualData.loans} />}
        {individualData.relatedApplications.length > 0 && (
          <IndividualRelatedApplicationsTable applications={individualData.relatedApplications} />
        )}
      </PageContent>
    </PageContainer>
  );
};

export default Home;
