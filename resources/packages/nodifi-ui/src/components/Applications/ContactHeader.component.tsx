import { Stack, Typography } from '@mui/material';
import { ComponentProps, ReactElement, useMemo } from 'react';
import { useApplication, useBusinessOrCommercialLayoutRoute, useRoleTree } from '../../hooks';
import { PageTitle } from '../common/Page/PageTitle.component';
import { ApplicationDetails } from './ApplicationDetails.component';

interface ContactHeaderProps extends ComponentProps<typeof Stack> {
  application?: string;
}

export const ContactHeader = ({ application, ...rest }: ContactHeaderProps): ReactElement => {
  const { data: applicationData } = useApplication(application);
  const { isRoute } = useBusinessOrCommercialLayoutRoute();
  const { data: roleTreeData } = useRoleTree(isRoute ? application : undefined);

  const title = useMemo(
    () => (roleTreeData?.consolidatedGroupName ? roleTreeData?.consolidatedGroupName : applicationData?.name),
    [applicationData?.name, roleTreeData?.consolidatedGroupName]
  );

  return (
    <Stack>
      <Stack {...rest}>
        <PageTitle
          title={title}
          subtitle={<ApplicationDetails />}
          endAdornment={
            <Typography>
              Enquiry <strong>{applicationData?.guid}</strong>
            </Typography>
          }
        />
      </Stack>
    </Stack>
  );
};
