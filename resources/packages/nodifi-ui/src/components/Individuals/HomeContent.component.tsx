import CakeOutlined from '@mui/icons-material/CakeOutlined';
import RecentActorsOutlined from '@mui/icons-material/RecentActorsOutlined';
import { Stack } from '@mui/material';
import { individuals as paths } from '@nodifi/paths/shared/individuals.paths';
import { getBirthdayMessage } from '@nodifi/utils';
import { useMemo } from 'react';
import { useNavigate } from 'react-router-dom';
import { useGetDuplicateIndividuals, useGetIndividualHome, useValidatedParams } from '../../hooks';
import { NewCrmInsightItem } from '../../types';
import { ApplicationsTable } from '../common/ApplicationsTable.component';
import { InsightsSection } from '../common/InsightsSection.component';
import { LoansTable } from '../common/LoansTable.component';
import { PageAlert } from '../common/Page/PageAlert.component';
import { RelatedApplicationsTable } from '../common/RelatedApplicationsTable.component';
import { IndividualPersonalDetails } from './IndividualPersonalDetails.component';
import { SoleTraderBusinessDetails } from './SoleTraderBusinessDetails.component';

export const HomeContent = () => {
  const { individual } = useValidatedParams(['individual']);
  const { data: individualData, isSuccess } = useGetIndividualHome(individual);
  const { data: duplicatesData } = useGetDuplicateIndividuals({
    firstName: individualData?.firstName,
    ...(individualData?.lastName && { lastName: individualData.lastName }),
    ...(individualData?.phone && { phone: individualData.phone }),
    ...(individualData?.email && { email: individualData.email }),
  });

  const navigate = useNavigate();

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

  const showNotificationArea = useMemo(
    () => individualData?.isArchived || !!birthdayMessage || (!!duplicatesData && duplicatesData.length > 1),
    [individualData, birthdayMessage, duplicatesData]
  );

  return (
    <>
      {showNotificationArea && (
        <Stack spacing={1}>
          {individualData?.isArchived && (
            <PageAlert
              severity="warning"
              label={'This user is currently archived, to un-archive edit their details.'}
            />
          )}
          {!!birthdayMessage && <PageAlert severity="info" icon={<CakeOutlined />} label={birthdayMessage} />}
          {!!duplicatesData && duplicatesData.length > 1 && (
            <PageAlert
              severity="info"
              icon={<RecentActorsOutlined />}
              label={'Potential duplicate contacts found, please review contacts to remove duplicates.'}
              primaryAction={{
                text: 'View',
                onClick: () => navigate(paths.individuals.individual.duplicates.href(individual)),
              }}
            />
          )}
        </Stack>
      )}

      <InsightsSection insights={getInsightsData} />

      <IndividualPersonalDetails address={individualData?.address} dateOfBirth={individualData?.dateOfBirth} />

      {individualData?.isSoleTrader && (
        <SoleTraderBusinessDetails
          abn={individualData.abn}
          tradingName={individualData.tradingName}
          abnStartDate={individualData.abnStartDate}
          gstRegisteredDate={individualData.gstRegisteredDate}
          businessAddress={individualData.businessAddress}
        />
      )}

      {individualData?.applications && individualData?.applications.length > 0 && (
        <ApplicationsTable applications={individualData.applications} />
      )}

      {individualData?.loans && individualData?.loans.length > 0 && <LoansTable loans={individualData.loans} />}

      {individualData?.relatedApplications && individualData?.relatedApplications.length > 0 && (
        <RelatedApplicationsTable applications={individualData.relatedApplications} />
      )}
    </>
  );
};
