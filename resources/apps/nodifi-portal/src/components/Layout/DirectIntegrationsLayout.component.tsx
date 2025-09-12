import { Stack } from '@mui/material';
import { DirectIntegrationsSideNavigation, NavigationBack } from '@nodifi/ui';
import { Outlet } from 'react-router-dom';

export const DirectIntegrationsLayout = () => {
  return (
    <Stack width="100%" maxWidth={'xl'} alignSelf={'center'} px={3}>
      <Stack mt={4} mb={2} spacing={2}>
        <NavigationBack label="Application Summary" to={'../'} />
      </Stack>
      <Stack direction={'row'} flexGrow={1} pb={0} spacing={3}>
        <DirectIntegrationsSideNavigation />
        <Outlet />
      </Stack>
    </Stack>
  );
};
