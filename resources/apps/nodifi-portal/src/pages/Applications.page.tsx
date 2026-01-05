import Add from '@mui/icons-material/Add';
import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import {
  ActionButtons,
  ApplicationsList,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleActionButtons,
} from '@nodifi/ui';
import { useMemo } from 'react';
import { useNavigate } from 'react-router';

const ApplicationsPage = () => {
  const navigate = useNavigate();
  const pageActions = useMemo(
    (): ActionButtons[] => [
      {
        label: 'Application',
        startIcon: Add,
        onClick: () => navigate(paths.applications.create.href()),
      },
    ],
    [navigate]
  );

  return (
    <PageContainer disableGutters={false}>
      <PageHeader>
        <PageTitle title={'Applications'} endAdornment={<PageTitleActionButtons actions={pageActions} />} />
      </PageHeader>
      <PageContent>
        <ApplicationsList searchable statusChips />
      </PageContent>
    </PageContainer>
  );
};

export default ApplicationsPage;
