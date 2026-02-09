import LocalPhoneOutlined from '@mui/icons-material/LocalPhoneOutlined';
import LocationOnOutlined from '@mui/icons-material/LocationOnOutlined';
import LoginIcon from '@mui/icons-material/Login';
import { Stack, Typography } from '@mui/material';
import { useMemo } from 'react';
import { useGetOrganisationIntroducers, useValidatedParams } from '../../hooks';
import { NewCrmInsightItem } from '../../types';
import { ApplicationsTable } from '../common/ApplicationsTable.component';
import { IconTile } from '../common/IconTile.component';
import { InsightsSection } from '../common/InsightsSection.component';
import { KeyValue } from '../common/KeyValue.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { LoansTable } from '../common/LoansTable.component';
import { PageLoader } from '../common/Page/PageLoader';
import { IntroducerContactsTable } from './IntroducerContactsTable.component';

export const OrganisationIntroducerContent = () => {
  const { organisation } = useValidatedParams('organisation');
  const { data: introducerData, isFetching } = useGetOrganisationIntroducers(organisation, { throwOnError: true });

  const insightsData: NewCrmInsightItem[] = useMemo(
    () =>
      introducerData
        ? [
            { label: 'Number of Referrals', value: introducerData?.numberOfReferrals },
            { label: 'Total Lending', value: introducerData?.totalLending.currency },
            { label: 'Total Commission', value: introducerData?.totalCommissions.currency },
          ]
        : [],
    [introducerData]
  );

  if (isFetching) {
    return <PageLoader isLoading />;
  }

  return (
    <Stack spacing={3}>
      <InsightsSection insights={insightsData} />
      <Typography variant={'h4'}>Introducer Details</Typography>

      <LayoutGrid breakPoints={{ xs: 12, sm: 3 }}>
        <Stack spacing={1} direction={'row'} alignItems={'center'}>
          <IconTile
            icon={LocationOnOutlined}
            bgColour={'grey.200'}
            iconColour={'primary'}
            width={'32px'}
            height={'32px'}
            iconSize="small"
          />
          <KeyValue keyText={'Agreement Type'} valueText={introducerData?.agreementType ?? '-'} />
        </Stack>
        <Stack spacing={1} direction={'row'} alignItems={'center'}>
          <IconTile
            icon={LocalPhoneOutlined}
            bgColour={'grey.200'}
            iconColour={'primary'}
            width={'32px'}
            height={'32px'}
            iconSize="small"
          />
          <KeyValue keyText={'Introducer Category'} valueText={introducerData?.introducerCategory ?? '-'} />
        </Stack>
        <Stack spacing={1} direction={'row'} alignItems={'center'} justifyContent={'space-between'}>
          <Stack spacing={1} direction={'row'} alignItems={'center'}>
            <IconTile
              icon={LoginIcon}
              bgColour={'grey.200'}
              iconColour={'primary'}
              width={'32px'}
              height={'32px'}
              iconSize="small"
            />
            <KeyValue
              keyText={'Referral Portal'}
              valueText={introducerData?.isReferralPortalActive ? 'Active' : 'Inactive'}
            />
          </Stack>
        </Stack>
      </LayoutGrid>
      <Stack>
        <Typography variant={'body2'} color={'textSecondary'}>
          Accounts Payable
        </Typography>
        <LayoutGrid container breakPoints={{ xs: 12, sm: 3, md: 3 }}>
          <KeyValue keyText={'Account Name'} valueText={introducerData?.introducerBankAccountName || '-'} />
          <Stack direction={'row'} spacing={3}>
            <KeyValue keyText={'BSB'} valueText={introducerData?.introducerBankAccountBsb || '-'} />
            <KeyValue keyText={'Account Number'} valueText={introducerData?.introducerBankAccountNumber || '-'} />
          </Stack>
          <KeyValue keyText={'Primary Accounts Email'} valueText={introducerData?.introducerPrimaryEmail || '-'} />
          <KeyValue keyText={'Secondary Accounts Email'} valueText={introducerData?.introducerSecondaryEmail || '-'} />
        </LayoutGrid>
      </Stack>
      {introducerData && (
        <IntroducerContactsTable contacts={introducerData.introducerContacts} isLoading={isFetching} />
      )}
      {introducerData && <ApplicationsTable applications={introducerData.applications} />}
      {introducerData && <LoansTable loans={introducerData.loans} showStartDate={false} showMaturityDate={false} />}
    </Stack>
  );
};
