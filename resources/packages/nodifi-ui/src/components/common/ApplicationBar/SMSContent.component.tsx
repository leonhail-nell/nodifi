import { Stack, Typography } from '@mui/material';
import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { useRouteHandle } from '../../../hooks';
import { ApplicationSmsContainer } from './ApplicationSmsContainer.component';
import { IndividualSmsContainer } from './IndividualSmsContainer.component';

export const SMSContent = () => {
  const { context } = useRouteHandle();

  return (
    <Stack sx={{ height: '100%', display: 'flex', flexDirection: 'column' }}>
      <Typography variant="h6" sx={{ flexShrink: 0, mb: 1 }}>
        SMS
      </Typography>

      {context === paths.individuals.path ? <IndividualSmsContainer /> : <ApplicationSmsContainer />}
    </Stack>
  );
};
