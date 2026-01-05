import CakeOutlined from '@mui/icons-material/CakeOutlined';
import RecentActorsOutlinedIcon from '@mui/icons-material/RecentActorsOutlined';
import { Stack } from '@mui/material';
import { individuals as paths } from '@nodifi/paths/shared/individuals.paths';
import {
  ApplicationsTable,
  IndividualPersonalDetails,
  InsightsSection,
  LoansTable,
  NewCrmHeading,
  NewCrmInsightItem,
  NewCrmTabs,
  PageAlert,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  RelatedApplicationsTable,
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

  const getInsightsData: NewCrmInsightItem[] = useMemo(
    () =>
      individualData
        ? [
            { label: 'Number of Enquiries', value: individualData.numberOfEnquiries },
            { label: 'Total Lending', value: individualData.totalLending.currency },
            { label: 'Total Commission', value: individualData.totalCommission.currency },
            { label: 'Active Loans', value: individualData.activeLoans },
          ]
        : [],
    [individualData]
  );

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
        <InsightsSection insights={getInsightsData} />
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
        {individualData.applications.length > 0 && <ApplicationsTable applications={individualData.applications} />}
        {individualData.loans.length > 0 && <LoansTable loans={individualData.loans} />}
        {individualData.relatedApplications.length > 0 && (
          <RelatedApplicationsTable applications={individualData.relatedApplications} />
        )}
      </PageContent>
    </PageContainer>
  );
};

export default Home;
