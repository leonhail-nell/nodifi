import CakeOutlined from '@mui/icons-material/CakeOutlined';
import RecentActorsOutlined from '@mui/icons-material/RecentActorsOutlined';
import { Stack, Typography } from '@mui/material';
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
  const { data: duplicatesData } = useGetDuplicateIndividuals(
    {
      firstName: individualData?.firstName,
      ...(individualData?.lastName && { lastName: individualData.lastName }),
      ...(individualData?.phone && { phone: individualData.phone }),
      ...(individualData?.email && { email: individualData.email }),
    },
    {
      enabled: !!individualData?.firstName && !!individualData?.lastName,
      throwOnError: true,
    }
  );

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
              variant="standard"
              label={'This individual is currently archived, to un-archive edit their details.'}
            />
          )}
          {!!birthdayMessage && (
            <PageAlert
              severity="info"
              variant="standard"
              icon={<CakeOutlined />}
              label={
                <Typography
                  component="span"
                  dangerouslySetInnerHTML={{ __html: birthdayMessage as string }}
                  sx={{ color: 'inherit', fontWeight: '600' }}
                />
              }
            />
          )}
          {!!duplicatesData && duplicatesData.length > 1 && (
            <PageAlert
              severity="info"
              variant="standard"
              icon={<RecentActorsOutlined />}
              label={'Potential duplicate individual found, please review to remove duplicates.'}
              primaryAction={{
                text: 'View',
                onClick: () => navigate(paths.individuals.individual.duplicates.href(individual)),
              }}
            />
          )}
        </Stack>
      )}

      <InsightsSection insights={getInsightsData} />

      <IndividualPersonalDetails
        address={individualData?.address}
        dateOfBirth={individualData?.dateOfBirth}
        originalLeadSource={individualData?.originalLeadSource}
      />
      {individualData?.isSoleTrader && (
        <SoleTraderBusinessDetails
          abn={individualData.abn}
          tradingName={individualData.tradingName}
          abnStartDate={individualData.abnStartDate}
          gstRegisteredDate={individualData.gstRegisteredDate}
          businessAddress={individualData.businessAddress}
        />
      )}
      <ApplicationsTable
        applications={individualData?.applications}
        totalCount={individualData?.applicationsCount}
        onClickViewAll={() => navigate(paths.individuals.individual.applications.href(individual))}
      />
      <LoansTable loans={individualData?.loans} />
      <RelatedApplicationsTable
        applications={individualData?.relatedApplications}
        totalCount={individualData?.relatedApplicationsCount}
        onClickViewAll={() => navigate(paths.individuals.individual.relatedApplications.href(individual))}
      />
    </>
  );
};
