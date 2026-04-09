import EditOutlinedIcon from '@mui/icons-material/EditOutlined';
import LocalPhoneOutlined from '@mui/icons-material/LocalPhoneOutlined';
import LocationOnOutlined from '@mui/icons-material/LocationOnOutlined';
import LoginIcon from '@mui/icons-material/Login';
import { Alert, Box, IconButton, Stack, Typography } from '@mui/material';
import { individuals as paths } from '@nodifi/paths/shared/individuals.paths';
import { organisations as organisationsPaths } from '@nodifi/paths/shared/organisations.paths';
import { CrmEnumsIntroducerCategory } from '@nodifi/types';
import { useCallback, useMemo } from 'react';
import { useNavigate, useParams } from 'react-router';
import { AssetFinanceExchangeLogo } from '../../constants';
import { NewCrmInsightItem } from '../../types';
import { ApplicationsTable } from '../common/ApplicationsTable.component';
import { ContactLink } from '../common/ContactLink.component';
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
  const { individual } = useParams();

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

  const showSoleTraderEditButton = useMemo(
    () => isSoleTrader && introducerData.isActive && !introducerData.isAfx,
    [introducerData.isActive, introducerData.isAfx, isSoleTrader]
  );

  const introducerCategoryText = useMemo(() => {
    return introducerData.introducerCategory === CrmEnumsIntroducerCategory.Other
      ? `${introducerData.introducerCategory} - ${introducerData.introducerOtherCategory}`
      : introducerData.introducerCategory;
  }, [introducerData.introducerOtherCategory, introducerData.introducerCategory]);

  const handleEditSoleTraderIntroducer = useCallback(() => {
    if (individual) {
      navigate(
        paths.individuals.individual.introducer.introducer.edit.href(individual, introducerData.introducerUserId),
        {
          state: { isSoleTrader: true },
        }
      );
    }
  }, [individual, introducerData.introducerUserId, navigate]);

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
      <LayoutGrid breakPoints={{ xs: 12, sm: 4 }}>
        <KeyValue icon={LocationOnOutlined} keyText={'Agreement Type'} valueText={introducerData.agreementType} />
        <KeyValue icon={LocalPhoneOutlined} keyText={'Introducer Category'} valueText={introducerCategoryText} />
        <Stack spacing={1} direction={'row'} alignItems={'center'} justifyContent={'space-between'}>
          <KeyValue
            icon={LoginIcon}
            keyText={'Referral Portal'}
            valueText={introducerData.isReferralPortalActive ? 'Active' : 'Inactive'}
          />
          {showSoleTraderEditButton && (
            <IconButton onClick={handleEditSoleTraderIntroducer}>
              <EditOutlinedIcon color="info" />
            </IconButton>
          )}
        </Stack>
      </LayoutGrid>
      <Stack>
        <Typography variant={'body2'} color={'textSecondary'}>
          Accounts Payable
        </Typography>
        <LayoutGrid container breakPoints={{ xs: 12, sm: 3, md: 3 }} spacing={3}>
          <KeyValue keyText={'Account Name'} valueText={introducerData.introducerBankAccountName} />
          <Stack direction={'row'} spacing={3}>
            <KeyValue keyText={'BSB'} valueText={introducerData.introducerBankAccountBsb} />
            <KeyValue keyText={'Account Number'} valueText={introducerData.introducerBankAccountNumber} />
          </Stack>
          <KeyValue
            keyText={'Primary Accounts Email'}
            valueText={
              <ContactLink
                href={`mailto:${introducerData.introducerPrimaryEmail}`}
                value={introducerData.introducerPrimaryEmail}
              />
            }
          />
          <KeyValue
            keyText={'Secondary Accounts Email'}
            valueText={
              <ContactLink
                href={`mailto:${introducerData.introducerSecondaryEmail}`}
                value={introducerData.introducerSecondaryEmail || '-'}
              />
            }
          />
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
      <ApplicationsTable
        applications={introducerData.applications}
        totalCount={introducerData.numberOfReferrals}
        onClickViewAll={() =>
          navigate(
            organisationsPaths.organisations.organisation.introducer.applications.href(introducerData.organisationId)
          )
        }
      />
      <LoansTable loans={introducerData.loans} showStartDate={false} showMaturityDate={false} />
    </Stack>
  );
};
