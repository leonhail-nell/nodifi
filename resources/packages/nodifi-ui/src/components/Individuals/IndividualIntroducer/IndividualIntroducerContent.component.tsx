import BusinessOutlinedIcon from '@mui/icons-material/BusinessOutlined';
import EditOutlinedIcon from '@mui/icons-material/EditOutlined';
import EmailOutlinedIcon from '@mui/icons-material/EmailOutlined';
import LocalPhoneOutlinedIcon from '@mui/icons-material/LocalPhoneOutlined';
import { Alert, Box, Chip, IconButton, Stack, Typography } from '@mui/material';
import { individuals as paths } from '@nodifi/paths/shared/individuals.paths';
import { organisations as orgPaths } from '@nodifi/paths/shared/organisations.paths';
import { useCallback, useMemo } from 'react';
import { useNavigate } from 'react-router-dom';
import { AssetFinanceExchangeLogo } from '../../../constants';
import { useValidatedParams } from '../../../hooks';
import { NewCrmInsightItem } from '../../../types';
import { ApplicationsTable } from '../../common/ApplicationsTable.component';
import { IconTile } from '../../common/IconTile.component';
import { InsightsSection } from '../../common/InsightsSection.component';
import { KeyValue } from '../../common/KeyValue.component';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { LoansTable } from '../../common/LoansTable.component';
import { PageAlert } from '../../common/Page/PageAlert.component';

export const IndividualIntroducerContent = ({
  introducer,
}: {
  introducer: App.Crm.Individuals.Data.Responses.IndividualIntroducerData;
}) => {
  const { individual } = useValidatedParams('individual');

  const navigate = useNavigate();

  const handleEditIntroducer = useCallback(() => {
    navigate(paths.individuals.individual.introducer.introducer.edit.href(individual, introducer.id));
  }, [individual, introducer.id, navigate]);

  const getInsightsData: NewCrmInsightItem[] = useMemo(
    () =>
      introducer
        ? [
            { label: 'Number of Referrals', value: introducer.numberOfReferrals },
            { label: 'Total Lending', value: introducer.totalLending.currency },
            { label: 'Total Commission', value: introducer.totalCommissions.currency },
          ]
        : [],
    [introducer]
  );

  return (
    <Stack spacing={3}>
      <Typography variant={'h2'}>{introducer.organisationName}</Typography>
      {(!introducer.isActive || introducer.isAfx) && (
        <Stack spacing={1}>
          {!introducer.isActive && (
            <Stack spacing={1}>
              <PageAlert severity="error" variant="standard" label={'Introducer is no longer active'} />
            </Stack>
          )}
          {introducer.isAfx && (
            <Alert icon={false}>
              <Stack direction={'row'} alignItems={'center'}>
                <Box component={'img'} width={98} src={AssetFinanceExchangeLogo} loading={'lazy'} />
              </Stack>
            </Alert>
          )}
        </Stack>
      )}

      <InsightsSection insights={getInsightsData} />

      <Stack spacing={2}>
        <Typography variant={'h4'}>Introducer Details</Typography>
        <LayoutGrid breakPoints={{ xs: 12, sm: 4 }}>
          <Stack
            spacing={1}
            direction={'row'}
            alignItems={'center'}
            sx={{ cursor: 'pointer' }}
            onClick={() => navigate(orgPaths.organisations.organisation.href(introducer.organisationId))}
          >
            <IconTile
              icon={BusinessOutlinedIcon}
              bgColour={'grey.200'}
              iconColour={'primary'}
              width={'32px'}
              height={'32px'}
              iconSize="small"
            />
            <KeyValue keyText={'Organisation'} valueText={introducer.organisationName} />
          </Stack>
          <Stack spacing={1} direction={'row'} alignItems={'center'}>
            <IconTile
              icon={LocalPhoneOutlinedIcon}
              bgColour={'grey.200'}
              iconColour={'primary'}
              width={'32px'}
              height={'32px'}
              iconSize="small"
            />
            <KeyValue keyText={'Phone'} valueText={introducer.introducerPhone || '-'} />
          </Stack>
          <Stack spacing={1} direction={'row'} alignItems={'center'} justifyContent={'space-between'}>
            <Stack spacing={1} direction={'row'} alignItems={'center'}>
              <IconTile
                icon={EmailOutlinedIcon}
                bgColour={'grey.200'}
                iconColour={'primary'}
                width={'32px'}
                height={'32px'}
                iconSize="small"
              />
              <KeyValue keyText={'Email'} valueText={introducer.introducerEmail || '-'} />
            </Stack>
            {introducer.isGroupActive && !introducer.isAfx && (
              <IconButton onClick={handleEditIntroducer}>
                <EditOutlinedIcon color="info" />
              </IconButton>
            )}
          </Stack>
        </LayoutGrid>
        <Stack direction={'row'} spacing={1} flexWrap={'wrap'} useFlexGap>
          {introducer.roles.map((role) => (
            <Chip variant="light" label={role} color="info" size="small" key={role} />
          ))}
          {introducer.isPrincipalAgreementHolder && (
            <Chip variant="light" label={'Principal Agreement Holder'} color="info" size="small" />
          )}
          {!introducer.isAfx && (
            <Chip
              variant="light"
              label={`Portal Access: ${introducer.portalAccountStatus}`}
              color="success"
              size="small"
            />
          )}
        </Stack>
      </Stack>
      <ApplicationsTable
        applications={introducer.applications}
        totalCount={introducer?.applicationsCount}
        onClickViewAll={() =>
          navigate(paths.individuals.individual.introducer.introducer.applications.href(individual, introducer.id))
        }
      />
      <LoansTable loans={introducer.loans} />
    </Stack>
  );
};
