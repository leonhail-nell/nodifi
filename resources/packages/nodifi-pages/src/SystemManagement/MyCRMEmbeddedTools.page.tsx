import GroupsOutlined from '@mui/icons-material/GroupsOutlined';
import IntegrationInstructionsOutlined from '@mui/icons-material/IntegrationInstructionsOutlined';
import { Stack } from '@mui/material';
import { systemManagement as paths } from '@nodifi/paths/shared/systemManagement.paths';
import { LayoutGrid, NavigationCard, PageContainer, PageHeader, PageTitle, useFeatureAccess } from '@nodifi/ui';
import { Link } from 'react-router-dom';

export const MyCRMEmbeddedToolsPage = () => {
  const { isAccessible } = useFeatureAccess();

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle title={'Asset Settings'} />
      </PageHeader>

      <Stack spacing={4}>
        <LayoutGrid spacing={2} breakPoints={{ xs: 12, sm: 6, md: 4 }}>
          {isAccessible('canViewGroups') && (
            <Link to={paths.systemManagement.groupSettings.href()} data-testid={'group-settings'}>
              <NavigationCard
                id={'groupSettings'}
                icon={GroupsOutlined}
                type={'vertical'}
                title={'Group Settings'}
                description={'Personalise and customise options available for your group.'}
                sx={{ height: '100%' }}
              />
            </Link>
          )}
          <Link to={paths.systemManagement.integrations.href()} data-testid={'lender-integrations'}>
            <NavigationCard
              id={'lenderIntegrationSettings'}
              icon={IntegrationInstructionsOutlined}
              type={'vertical'}
              title={'Lender Integration Settings'}
              description={'Configure your integrations with lenders to enable direct API submissions.'}
              sx={{ height: '100%' }}
            />
          </Link>
        </LayoutGrid>
      </Stack>
    </PageContainer>
  );
};
