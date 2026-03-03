import LocalPhoneOutlined from '@mui/icons-material/LocalPhoneOutlined';
import LocationOnOutlined from '@mui/icons-material/LocationOnOutlined';
import LoginIcon from '@mui/icons-material/Login';
import { Alert, Box, Stack, Typography } from '@mui/material';
import { individuals as paths } from '@nodifi/paths/shared/individuals.paths';
import { CrmEnumsIntroducerCategory } from '@nodifi/types';
import { useMemo } from 'react';
import { useNavigate } from 'react-router';
import { AssetFinanceExchangeLogo } from '../../constants';
import { NewCrmInsightItem } from '../../types';
import { ApplicationsTable } from '../common/ApplicationsTable.component';
import { IconTile } from '../common/IconTile.component';
import { InsightsSection } from '../common/InsightsSection.component';
import { KeyValue } from '../common/KeyValue.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { LoansTable } from '../common/LoansTable.component';
import { PageAlert } from '../common/Page/PageAlert.component';
import { IntroducerContactsTable } from './IntroducerContactsTable.component';

export const OrganisationIntroducerContent = ({
  introducerData,
  isSoleTrader = false,
}: {
  introducerData: App.Crm.Organisations.Data.Responses.OrganisationIntroducerData;
  isSoleTrader?: boolean;
}) => {
  const navigate = useNavigate();

  const insightsData: NewCrmInsightItem[] = useMemo(
    () =>
      introducerData
        ? [
            { label: 'Number of Referrals', value: introducerData.numberOfReferrals },
            { label: 'Total Lending', value: introducerData.totalLending.currency },
            { label: 'Total Commission', value: introducerData.totalCommissions.currency },
          ]
        : [],
    [introducerData]
  );

  const introducerCategoryText = useMemo(() => {
    return introducerData.introducerCategory === CrmEnumsIntroducerCategory.Other
      ? `${introducerData.introducerCategory} - ${introducerData.introducerOtherCategory}`
      : introducerData.introducerCategory;
  }, [introducerData.introducerOtherCategory, introducerData.introducerCategory]);

  return (
    <Stack spacing={3}>
      {isSoleTrader && <Typography variant={'h2'}>{introducerData.name}</Typography>}
      {(!introducerData.isActive || introducerData.isAfx) && (
        <Stack spacing={1}>
          {!introducerData.isActive && (
            <Stack spacing={1}>
              <PageAlert severity="error" variant="standard" label={'Introducer is no longer active'} />
            </Stack>
          )}
          {introducerData.isAfx && (
            <Alert icon={false}>
              <Stack direction={'row'} alignItems={'center'}>
                <Box component={'img'} width={98} src={AssetFinanceExchangeLogo} loading={'lazy'} />
              </Stack>
            </Alert>
          )}
        </Stack>
      )}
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
          <KeyValue keyText={'Agreement Type'} valueText={introducerData.agreementType ?? '-'} />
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
          <KeyValue keyText={'Introducer Category'} valueText={introducerCategoryText ?? '-'} />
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
              valueText={introducerData.isReferralPortalActive ? 'Active' : 'Inactive'}
            />
          </Stack>
        </Stack>
      </LayoutGrid>
      <Stack>
        <Typography variant={'body2'} color={'textSecondary'}>
          Accounts Payable
        </Typography>
        <LayoutGrid container breakPoints={{ xs: 12, sm: 3, md: 3 }}>
          <KeyValue keyText={'Account Name'} valueText={introducerData.introducerBankAccountName || '-'} />
          <Stack direction={'row'} spacing={3}>
            <KeyValue keyText={'BSB'} valueText={introducerData.introducerBankAccountBsb || '-'} />
            <KeyValue keyText={'Account Number'} valueText={introducerData.introducerBankAccountNumber || '-'} />
          </Stack>
          <KeyValue keyText={'Primary Accounts Email'} valueText={introducerData.introducerPrimaryEmail || '-'} />
          <KeyValue keyText={'Secondary Accounts Email'} valueText={introducerData.introducerSecondaryEmail || '-'} />
        </LayoutGrid>
      </Stack>

      {!isSoleTrader && (
        <IntroducerContactsTable
          contacts={introducerData.introducerContacts}
          showAddIntroducerContact={!introducerData.isAfx && introducerData.isActive}
          onViewContact={(individualId, userId) =>
            navigate(paths.individuals.individual.introducer.introducer.href(individualId, userId))
          }
        />
      )}
      {!!introducerData.applications.length && <ApplicationsTable applications={introducerData.applications} />}
      {!!introducerData.loans.length && (
        <LoansTable loans={introducerData.loans} showStartDate={false} showMaturityDate={false} />
      )}
    </Stack>
  );
};
