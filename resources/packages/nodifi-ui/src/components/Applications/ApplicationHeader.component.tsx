import { Stack } from '@mui/material';
import { ComponentProps, ReactElement, useMemo } from 'react';
import { useApplication, useBusinessOrCommercialLayoutRoute, useRoleTree } from '../../hooks';
import { CoPilotIcon } from '../common/Icons/CoPilotIcon.component';
import { PageAlert } from '../common/Page/PageAlert.component';
import { PageTitle } from '../common/Page/PageTitle.component';
import { PageWrapper } from '../common/Page/PageWrapper.component';
import { ApplicationDetails } from './ApplicationDetails.component';

interface ApplicationHeaderProps extends ComponentProps<typeof Stack> {
  application?: string;
}

export const ApplicationHeader = ({ application }: ApplicationHeaderProps): ReactElement => {
  const { data: applicationData } = useApplication(application);
  const { isRoute } = useBusinessOrCommercialLayoutRoute();
  const { data: roleTreeData } = useRoleTree(isRoute ? application : undefined);

  const title = useMemo(
    () => (roleTreeData?.consolidatedGroupName ? roleTreeData?.consolidatedGroupName : applicationData?.name),
    [applicationData?.name, roleTreeData?.consolidatedGroupName]
  );

  const showCoPilot = useMemo(
    () => applicationData?.isCoPilot && !applicationData?.applicationUserContext?.isCoPilotReferredBy,
    [applicationData?.isCoPilot, applicationData?.applicationUserContext?.isCoPilotReferredBy]
  );

  return (
    <Stack>
      <PageTitle title={title} subtitle={<ApplicationDetails />} variant={'compact'} />

      {showCoPilot && (
        <PageWrapper variant="compact">
          <PageAlert
            variant="compact"
            color="nodifi-blue"
            icon={<CoPilotIcon variant={'light'} sx={{ mt: 0.3 }} />}
            label="Co-Pilot Activated"
            sx={{ width: '100%' }}
          />
        </PageWrapper>
      )}
    </Stack>
  );
};
