import { Stack } from '@mui/material';
import {
  DirectIntegrationsSideNavigation,
  NavigationBack,
  PageContainer,
  PageLoader,
  useApplication,
  useGetCurrentDirectIntegration,
  useValidatedParams,
} from '@nodifi/ui';
import { Outlet } from 'react-router-dom';

export const DirectIntegrationsLayout = () => {
  const { application } = useValidatedParams('application');

  const { isSuccess: isApplicationSuccess } = useApplication(application, { useErrorBoundary: true });

  const { isSuccess: isCurrentIntegrationSuccess } = useGetCurrentDirectIntegration(application, {
    useErrorBoundary: true,
  });

  if (!isApplicationSuccess || !isCurrentIntegrationSuccess) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer>
      <Stack width="100%" maxWidth={'xl'} alignSelf={'center'} px={3} flexGrow={1}>
        <Stack mt={4} mb={2} spacing={2}>
          <NavigationBack label="Application Summary" to={'../'} />
        </Stack>
        <Stack direction={'row'} flexGrow={1} pb={0} spacing={3}>
          <DirectIntegrationsSideNavigation />
          <Outlet />
        </Stack>
      </Stack>
    </PageContainer>
  );
};
