import AddModeratorOutlined from '@mui/icons-material/AddModeratorOutlined';
import DescriptionOutlined from '@mui/icons-material/DescriptionOutlined';
import GroupsOutlined from '@mui/icons-material/GroupOutlined';
import HubOutlined from '@mui/icons-material/HubOutlined';
import IntegrationInstructionsOutlined from '@mui/icons-material/IntegrationInstructionsOutlined';
import SettingsOutlined from '@mui/icons-material/SettingsOutlined';
import StorefrontOutlined from '@mui/icons-material/StorefrontOutlined';
import { Stack, Typography } from '@mui/material';
import { useMemo } from 'react';
import { Link } from 'react-router-dom';
import { LayoutGrid, NavigationCard, PageContainer, PageHeader, PageTitle } from '../../components';
import { useFeatureAccess } from '../../hooks';

export const NodifiCRMEmbeddedToolsPage = () => {
  const { isAccessible, currentUser } = useFeatureAccess();
  const isHubOwner = useMemo(() => !!currentUser?.user?.defaultGroup?.isHubOwner, [currentUser]);

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <PageTitle title="System Management" />
      </PageHeader>

      <Stack spacing={4}>
        <Stack spacing={1}>
          <Typography variant="h4">Asset Finance Exchange</Typography>

          {isHubOwner && isAccessible('canExecuteReferralHubAgreement') ? (
            <LayoutGrid columnSpacing={2} rowSpacing={2} breakPoints={{ xs: 12, sm: 6, md: 4 }}>
              <Link to={'/marketplace'} data-testid={'marketplace'}>
                <NavigationCard
                  id={'referralMarketPlace'}
                  icon={HubOutlined}
                  type={'vertical'}
                  title={'Marketplace'}
                  description={'View and create referral agreements with other partners on the Asset Finance Exchange.'}
                  sx={{ height: '100%' }}
                />
              </Link>
              <Link to={'/marketplace/owned'} data-testid={'agreements'}>
                <NavigationCard
                  id={'referralAgreements'}
                  icon={DescriptionOutlined}
                  type={'vertical'}
                  title={'Referral Agreements'}
                  description={
                    'View referral agreements which have been created with partners on the Asset Finance Exchange.'
                  }
                  sx={{ height: '100%' }}
                />
              </Link>
              <Link to={'/marketplace/owned/settings'} data-testid={'hub-settings'}>
                <NavigationCard
                  id={'marketPlaceSettings'}
                  icon={SettingsOutlined}
                  type={'vertical'}
                  title={'Settings'}
                  description={
                    'Manage referral hub availability and visibility along with the default pricing for new agreements.'
                  }
                  sx={{ height: '100%' }}
                />
              </Link>
              <Link to={'/marketplace/owned/profile'} data-testid={'hub-profile'}>
                <NavigationCard
                  id={'marketPlaceProfile'}
                  icon={StorefrontOutlined}
                  type={'vertical'}
                  title={'Profile'}
                  description={'Manage the details shown to partners viewing the Asset Finance Exchange'}
                  sx={{ height: '100%' }}
                />
              </Link>
            </LayoutGrid>
          ) : (
            <LayoutGrid columnSpacing={2} rowSpacing={2} breakPoints={{ xs: 12, sm: 6, md: 4 }}>
              <Link to={'/marketplace'} data-testid={'marketplace'}>
                <NavigationCard
                  id={'referralMarketPlace'}
                  icon={HubOutlined}
                  type={'vertical'}
                  title={'Marketplace'}
                  description={'View and create referral agreements with other partners on the Asset Finance Exchange.'}
                  sx={{ height: '100%' }}
                />
              </Link>
            </LayoutGrid>
          )}
        </Stack>

        <Stack spacing={1}>
          <Typography variant="h4">Other</Typography>
          <LayoutGrid columnSpacing={2} rowSpacing={2} breakPoints={{ xs: 12, sm: 6, md: 4 }}>
            {isAccessible('canViewGroups') && (
              <Link to={'/system-management/group-settings'} data-testid={'group-settings'}>
                <NavigationCard
                  id={'groupSettings'}
                  icon={GroupsOutlined}
                  type="vertical"
                  title="Group Settings"
                  description="Personalise and customise options available for your group."
                  sx={{ height: '100%' }}
                />
              </Link>
            )}
            <Link to={'/system-management/integrations'} data-testid={'integration-settings'}>
              <NavigationCard
                id={'lenderIntegrationSettings'}
                icon={IntegrationInstructionsOutlined}
                type="vertical"
                title="Lender Integration Settings"
                description="Configure your integrations with lenders to enable direct API submissions."
                sx={{ height: '100%' }}
              />
            </Link>
          </LayoutGrid>
        </Stack>

        <Stack spacing={1}>
          <Typography variant="h4">Incident Reporting</Typography>
          <LayoutGrid columnSpacing={2} rowSpacing={2} breakPoints={{ xs: 12, sm: 6, md: 4 }}>
            <Link to={'/report-incident'} data-testid={'incident-reporting'}>
              <NavigationCard
                id={'incidentReporting'}
                icon={AddModeratorOutlined}
                type="vertical"
                title="Report a Security Concern"
                description="This form is for all staff, customers and partners to report security incidents."
                sx={{ height: '100%' }}
              />
            </Link>
          </LayoutGrid>
        </Stack>
      </Stack>
    </PageContainer>
  );
};
